<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Lending;
use App\Models\Item;
use App\Exports\LendingsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with(['items', 'editor'])->latest()->get();
        return view('staff.lendings.index', compact('lendings'));
    }

    public function create()
    {
        // Hanya ambil barang yang secara fisik ada (total > 0)
        $items = Item::where('total', '>', 0)->get();
        return view('staff.lendings.create', compact('items'));
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'ket' => 'nullable|string',
        'items' => 'required|array',
        'totals' => 'required|array',
    ]);

    $itemsArr = $request->items;
    $totalsArr = $request->totals;

    // 1. Kumpulkan dan jumlahkan total barang jika ada barang yang sama diinput lebih dari 1 baris
    $requestedItems = [];
    foreach ($itemsArr as $index => $itemId) {
        if (!isset($requestedItems[$itemId])) {
            $requestedItems[$itemId] = 0;
        }
        $requestedItems[$itemId] += $totalsArr[$index];
    }

    // 2. Validasi Ketersediaan (Available) Stok dari total agregasi
    foreach ($requestedItems as $itemId => $totalRequested) {
        $itemCheck = Item::findOrFail($itemId);

        if ($totalRequested > $itemCheck->available) {
            return back()->withErrors(['error' => "Gagal! Total peminjaman untuk '{$itemCheck->name}' sebanyak {$totalRequested} unit, melebihi sisa stok yang tersedia ({$itemCheck->available} unit)."]);
        }
    }

    // 3. Jika aman, Buat Data Induk Lending
    $lending = Lending::create([
        'name' => $request->name,
        'ket' => $request->ket,
        'loan_date' => now(),
'edited_by' => Auth::user()->id,
        'return_date' => null
    ]);


    // 4. Simpan ke Pivot Table (Menggunakan data array asli agar riwayat input per baris tetap utuh)
    foreach ($itemsArr as $index => $itemId) {
        $lending->items()->attach($itemId, [
            'total_borrowed' => $totalsArr[$index]
        ]);
    }

    return redirect()->route('staff.lendings.index')->with('success', 'Peminjaman berhasil dicatat!');
}

    // Menampilkan form pengembalian dengan detail kondisi barang
    public function returnForm(Lending $lending)
    {
        $lending->load('items');
        return view('staff.lendings.return', compact('lending'));
    }

    public function show(Lending $lending)
    {
        $lending->load(['items', 'editor']);
        return view('staff.lendings.show', compact('lending'));
    }

    // Proses validasi dan pencatatan pengembalian barang
    public function markAsReturned(Request $request, Lending $lending)
    {
        $request->validate([
            'returned_damaged' => 'required|array',
            'returned_damaged.*' => 'required|integer|min:0',
            'ket' => 'nullable|string',
        ]);

        $returnedDamaged = $request->input('returned_damaged', []);

        foreach ($lending->items as $item) {
            $damaged = isset($returnedDamaged[$item->id]) ? (int) $returnedDamaged[$item->id] : 0;
            $borrowed = $item->pivot->total_borrowed;
            $good = $borrowed - $damaged;

            if ($damaged > $borrowed) {
                return back()->withErrors([
                    'error' => "Jumlah barang rusak untuk '{$item->name}' tidak boleh melebihi jumlah pinjam ({$borrowed})."
                ])->withInput();
            }

            $lending->items()->updateExistingPivot($item->id, [
                'returned_good' => $good,
                'returned_damaged' => $damaged,
            ]);

            if ($damaged > 0) {
                $item->increment('repair', $damaged);
            }
        }

        $lending->update([
            'return_date' => now(),
            'ket' => $request->input('ket'),
        ]);

        return redirect()->route('staff.lendings.index')
            ->with('success', 'Pengembalian berhasil dicatat dan kondisi barang telah diperbarui.');
    }

    // Fungsi Hapus Data
    // public function destroy(Lending $lending)
    // {
    //     $lending->items()->detach(); // Hapus pivot-nya dulu
    //     $lending->delete(); // Baru hapus datanya
    //     return back()->with('deleted_lending', 'Data peminjaman berhasil dihapus.');
    // }

    public function exportExcel()
    {
        return Excel::download(new LendingsExport, 'data_peminjaman.xlsx');
    }
}

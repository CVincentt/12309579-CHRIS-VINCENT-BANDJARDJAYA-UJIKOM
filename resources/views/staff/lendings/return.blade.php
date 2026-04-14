@extends('layouts.app')
@section('title', 'Pengembalian Peminjaman')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold">Form Pengembalian Peminjaman</h5>
                <a href="{{ route('staff.lendings.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('staff.lendings.return', $lending->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" class="form-control" value="{{ $lending->name }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($lending->loan_date)->format('d M Y H:i:s') }}" disabled>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-center">Dipinjam</th>
                                    <th class="text-center">Returned Bagus</th>
                                    <th class="text-center">Returned Rusak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lending->items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center">{{ $item->pivot->total_borrowed }}</td>
                                        <td class="text-center">
                                            <input type="number"
                                                class="form-control returned-good"
                                                readonly
                                                value="{{ old('returned_damaged.' . $item->id) !== null ? ($item->pivot->total_borrowed - old('returned_damaged.' . $item->id)) : $item->pivot->total_borrowed }}"
                                            >
                                        </td>
                                        <td class="text-center">
                                            <input type="number"
                                                class="form-control returned-damaged"
                                                min="0"
                                                max="{{ $item->pivot->total_borrowed }}"
                                                name="returned_damaged[{{ $item->id }}]"
                                                value="{{ old('returned_damaged.' . $item->id, 0) }}"
                                                data-borrowed="{{ $item->pivot->total_borrowed }}"
                                                data-target="returned-good-{{ $item->id }}"
                                            >
                                            <input type="hidden" name="borrowed[{{ $item->id }}]" value="{{ $item->pivot->total_borrowed }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.querySelectorAll('.returned-damaged').forEach(function (input) {
                                input.addEventListener('input', function () {
                                    const borrowed = parseInt(this.dataset.borrowed) || 0;
                                    let damaged = parseInt(this.value);
                                    if (isNaN(damaged) || damaged < 0) damaged = 0;
                                    if (damaged > borrowed) damaged = borrowed;
                                    this.value = damaged;
                                    const goodInput = this.closest('tr').querySelector('.returned-good');
                                    if (goodInput) {
                                        goodInput.value = borrowed - damaged;
                                    }
                                });
                            });
                        });
                    </script>

                    <div class="mb-4">
                        <label for="ket" class="form-label">Keterangan</label>
                        <textarea id="ket" name="ket" rows="3" class="form-control">{{ old('ket', $lending->ket) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('staff.lendings.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

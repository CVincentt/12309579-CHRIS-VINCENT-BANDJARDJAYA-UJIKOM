@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Data Peminjaman Barang</h5>
        <div>
            <a href="{{ route('staff.lendings.export') }}" class="btn btn-success btn-sm me-2"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
            <a href="{{ route('staff.lendings.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Pinjaman</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Items & Total.</th>
                        <th class="text-center">Returned Bagus.</th>
                        <th class="text-center">Returned Rusak.</th>
                        <th>Nama Peminjam.</th>
                        <th>Keterangan.</th>
                        <th>Date.</th>
                        <th>Returned.</th>
                        <th>Edited By.</th>
                        <th class="text-center">Action.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lendings as $lending)
                    <tr>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach($lending->items as $item)
                                    <li>{{ $item->name }} (<b>{{ $item->pivot->total_borrowed }}</b>)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-center">
                            @if($lending->return_date)
                                {{ collect($lending->items)->sum(function ($item) { return $item->pivot->returned_good ?? 0; }) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            @if($lending->return_date)
                                {{ collect($lending->items)->sum(function ($item) { return $item->pivot->returned_damaged ?? 0; }) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $lending->name }}</td>
                        <td>{{ $lending->ket ?? '-' }}</td>
                        <td>
                            <small>
                                Pinjam: {{ $lending->loan_date->format('d M Y H:i:s') }} <br>
                                <span class="text-muted">{{ $lending->loan_date->diffForHumans() }}</span>
                                @if($lending->return_date)
                                    <span class="text-success d-block mt-1">
                                        Kembali: {{ $lending->return_date->format('d M Y H:i:s') }}
                                    </span>
                                    <span class="text-muted">{{ $lending->return_date->diffForHumans() }}</span>
                                @endif
                            </small>
                        </td>
                        <td class="text-center">
                            @if($lending->return_date)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-warning text-dark">No</span>
                            @endif
                        </td>
                        <td>{{ $lending->editor->name ?? 'Sistem' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                @if($lending->return_date)
                                    <a href="{{ route('staff.lendings.show', $lending->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> View</a>
                                @endif

                                @if(!$lending->return_date)
                                    <a href="{{ route('staff.lendings.return.form', $lending->id) }}" class="btn btn-danger btn-sm"><i class="bi bi-check-circle"></i> Return?</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

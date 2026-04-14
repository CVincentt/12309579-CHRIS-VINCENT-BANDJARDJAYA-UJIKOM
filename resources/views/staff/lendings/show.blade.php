@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Detail Data Peminjaman</h5>
        <a href="{{ route('staff.lendings.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-5">Nama Peminjam</dt>
                    <dd class="col-sm-7">{{ $lending->name }}</dd>

                    <dt class="col-sm-5">Keterangan</dt>
                    <dd class="col-sm-7">{{ $lending->ket ?? '-' }}</dd>

                    <dt class="col-sm-5">Tanggal Pinjam</dt>
                    <dd class="col-sm-7">
                        {{ $lending->loan_date->format('d M Y H:i:s') }}
                        <br>
                        <small class="text-muted">{{ $lending->loan_date->diffForHumans() }}</small>
                    </dd>

                    <dt class="col-sm-5">Tanggal Kembali</dt>
                    <dd class="col-sm-7">
                        @if($lending->return_date)
                            {{ $lending->return_date->format('d M Y H:i:s') }}
                            <br>
                            <small class="text-muted">{{ $lending->return_date->diffForHumans() }}</small>
                        @else
                            <span class="badge bg-warning text-dark">Belum kembali</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Edited By</dt>
                    <dd class="col-sm-7">{{ $lending->editor->name ?? 'Sistem' }}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <h6 class="fw-semibold">Status</h6>
                <p>
                    @if($lending->return_date)
                        <span class="badge bg-success">Returned</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending Return</span>
                    @endif
                </p>
            </div>
        </div>

        <h6 class="mb-3">Daftar Barang</h6>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Barang</th>
                        <th class="text-center">Jumlah Pinjam</th>
                        <th class="text-center">Returned Bagus</th>
                        <th class="text-center">Returned Rusak</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lending->items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td class="text-center">{{ $item->pivot->total_borrowed }}</td>
                            <td class="text-center">{{ $item->pivot->returned_good ?? '-' }}</td>
                            <td class="text-center">{{ $item->pivot->returned_damaged ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

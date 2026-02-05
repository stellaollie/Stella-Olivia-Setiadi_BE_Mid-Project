@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Dashboard</h1>
        <div class="muted">Ringkasan data perpustakaan dan peminjaman.</div>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Tambah Peminjaman</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Total Buku</div>
                <div class="fs-3 fw-bold">{{ $totalBooks }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Total Anggota</div>
                <div class="fs-3 fw-bold">{{ $totalMembers }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Total Transaksi</div>
                <div class="fs-3 fw-bold">{{ $totalBorrowings }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Buku Dipinjam (Qty)</div>
                <div class="fs-3 fw-bold">{{ $totalBooksBorrowedNow }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Borrowed</div>
                <div class="fs-3 fw-bold">{{ $borrowedTransactions }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Returned</div>
                <div class="fs-3 fw-bold">{{ $returnedTransactions }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="muted">Anggota Aktif</div>
                <div class="fs-3 fw-bold">{{ $activeMembers }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 fw-bold mb-0">Transaksi Terbaru</h2>
            <a href="{{ route('borrowings.index') }}" class="text-decoration-none">Lihat semua</a>
        </div>

        @if($latestBorrowings->count() === 0)
            <div class="muted">Belum ada transaksi.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestBorrowings as $b)
                            <tr>
                                <td class="fw-semibold">{{ $b->id }}</td>
                                <td>{{ $b->member->name ?? '-' }}</td>
                                <td>{{ $b->borrow_date }}</td>
                                <td>
                                    @if($b->status === 'borrowed')
                                        <span class="badge-status badge-borrowed">borrowed</span>
                                    @else
                                        <span class="badge-status badge-returned">returned</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('borrowings.show', $b->id) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

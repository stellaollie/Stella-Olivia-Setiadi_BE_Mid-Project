@extends('layouts.app')

@section('title', 'Borrowings')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Borrowings</h1>
        <div class="muted">Kelola transaksi peminjaman & pengembalian buku.</div>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Tambah Borrowing</a>
</div>

<div class="card">
    <div class="card-body">
        @if($borrowings->count() === 0)
            <div class="muted">Belum ada transaksi peminjaman.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 90px;">ID</th>
                            <th>Member</th>
                            <th style="width: 140px;">Borrow Date</th>
                            <th style="width: 140px;">Return Date</th>
                            <th style="width: 120px;">Status</th>
                            <th style="width: 260px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $b)
                            <tr>
                                <td class="fw-semibold">{{ $b->id }}</td>
                                <td class="fw-semibold">{{ $b->member->name ?? '-' }}</td>
                                <td>{{ $b->borrow_date }}</td>
                                <td>{{ $b->return_date ?? '-' }}</td>
                                <td>
                                    @if($b->status === 'borrowed')
                                        <span class="badge rounded-pill text-bg-warning">Borrowed</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-success">Returned</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('borrowings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary">Show</a>
                                    <a href="{{ route('borrowings.edit', $b->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                                    <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin mau hapus transaksi ini? (stok akan disesuaikan)')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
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

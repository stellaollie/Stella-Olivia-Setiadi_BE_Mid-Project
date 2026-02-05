@extends('layouts.app')

@section('title', 'Borrowing Detail')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Borrowing #{{ $borrowing->id }}</h1>
        <div class="muted">
            Member: <span class="fw-semibold">{{ $borrowing->member->name ?? '-' }}</span> •
            Borrow Date: <span class="fw-semibold">{{ $borrowing->borrow_date }}</span>
        </div>
    </div>

    <div class="d-flex gap-2">
        @if($borrowing->status === 'borrowed')
            <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST"
                  onsubmit="return confirm('Konfirmasi: buku sudah dikembalikan?')">
                @csrf
                <button class="btn btn-success" type="submit">Return</button>
            </form>
        @endif

        <a href="{{ route('borrowings.edit', $borrowing->id) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="muted">Status</div>
                <div class="mt-1">
                    @if($borrowing->status === 'borrowed')
                        <span class="badge rounded-pill text-bg-warning">Borrowed</span>
                    @else
                        <span class="badge rounded-pill text-bg-success">Returned</span>
                    @endif
                </div>

                <hr>

                <div class="muted">Return Date</div>
                <div class="fw-semibold">{{ $borrowing->return_date ?? '-' }}</div>

                <div class="muted mt-3">Total Qty</div>
                <div class="fw-semibold">
                    {{ $borrowing->details->sum('quantity') }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-body">
                <h2 class="h6 fw-bold mb-3">Detail Buku</h2>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Author</th>
                                <th style="width: 120px;">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowing->details as $d)
                                <tr>
                                    <td class="fw-semibold">{{ $d->book->title ?? '-' }}</td>
                                    <td class="muted">{{ $d->book->author ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $d->quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

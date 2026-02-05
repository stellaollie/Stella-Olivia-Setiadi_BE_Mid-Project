@extends('layouts.app')

@section('title', 'Book Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Book Detail</h1>
        <div class="muted">{{ $book->title }}</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-3">
                @if($book->cover_image)
                    <img src="{{ asset('storage/'.$book->cover_image) }}" alt="cover"
                         style="width:100%;max-width:220px;height:auto;border-radius:12px;border:1px solid #e5e7eb;">
                @else
                    <div class="muted">Tidak ada cover.</div>
                @endif
            </div>

            <div class="col-12 col-md-9">
                <div class="row g-2">
                    <div class="col-12 col-md-6"><div class="muted">Author</div><div class="fw-semibold">{{ $book->author }}</div></div>
                    <div class="col-12 col-md-6"><div class="muted">Category</div><div class="fw-semibold">{{ $book->category->name ?? '-' }}</div></div>
                    <div class="col-12 col-md-6"><div class="muted">ISBN</div><div class="fw-semibold">{{ $book->isbn ?? '-' }}</div></div>
                    <div class="col-12 col-md-6"><div class="muted">Publisher</div><div class="fw-semibold">{{ $book->publisher ?? '-' }}</div></div>
                    <div class="col-12 col-md-6"><div class="muted">Publication Year</div><div class="fw-semibold">{{ $book->publication_year ?? '-' }}</div></div>
                    <div class="col-12 col-md-6"><div class="muted">Stock</div><div class="fw-semibold">{{ $book->stock }}</div></div>
                </div>

                <hr>

                <div class="muted mb-1">Description</div>
                <div>{{ $book->description ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

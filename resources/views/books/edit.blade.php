@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Edit Book</h1>
        <div class="muted">Perbarui data buku.</div>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id', $book->category_id)==$c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Publication Year</label>
                    <input type="number" name="publication_year" class="form-control" value="{{ old('publication_year', $book->publication_year) }}">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" min="0" class="form-control" value="{{ old('stock', $book->stock) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Cover Image</label>
                    @if($book->cover_image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$book->cover_image) }}" alt="cover"
                                 style="width:90px;height:120px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;">
                        </div>
                    @endif
                    <input type="file" name="cover_image" class="form-control">
                    <div class="muted mt-1">Upload ulang jika ingin mengganti cover.</div>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $book->description) }}</textarea>
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-primary" type="submit">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

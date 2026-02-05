@extends('layouts.app')

@section('title', 'Create Book')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Tambah Book</h1>
        <div class="muted">Isi data buku dan stok awal.</div>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- pilih kategori --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id')==$c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="{{ old('isbn') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control" value="{{ old('publisher') }}">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Publication Year</label>
                    <input type="number" name="publication_year" class="form-control" value="{{ old('publication_year') }}">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" min="0" class="form-control" value="{{ old('stock', 0) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Cover Image</label>
                    <input type="file" name="cover_image" class="form-control">
                    <div class="muted mt-1">Format bebas, disarankan JPG/PNG.</div>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

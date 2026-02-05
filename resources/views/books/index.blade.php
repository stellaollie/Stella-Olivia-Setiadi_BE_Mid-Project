@extends('layouts.app')

@section('title', 'Books')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Books</h1>
        <div class="muted">Kelola data buku, stok, dan kategori.</div>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Book</a>
</div>

@php
  $search = $search ?? request('search');
  $categoryId = $categoryId ?? request('category_id');
@endphp

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('books.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari judul atau author..." value="{{ $search ?? '' }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Semua kategori --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ (string)$categoryId === (string)$c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
                <a class="btn btn-outline-secondary w-100" href="{{ route('books.index') }}">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($books->count() === 0)
            <div class="muted">Data buku tidak ditemukan.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Cover</th>
                            <th>Judul</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th style="width: 90px;">Year</th>
                            <th style="width: 90px;">Stock</th>
                            <th style="width: 210px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $b)
                            <tr>
                                <td>
                                    @if($b->cover_image)
                                        <img src="{{ asset('storage/'.$b->cover_image) }}"
                                             alt="cover"
                                             style="width:48px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;">
                                    @else
                                        <div style="width:48px;height:64px;border-radius:8px;border:1px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:12px;">
                                            N/A
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $b->title }}</td>
                                <td>{{ $b->author }}</td>
                                <td class="muted">{{ $b->category->name ?? '-' }}</td>
                                <td>{{ $b->publication_year ?? '-' }}</td>
                                <td>
                                    @if($b->stock <= 0)
                                        <span class="badge-status badge-borrowed">Out</span>
                                    @else
                                        <span class="badge-status badge-returned">{{ $b->stock }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('books.show', $b->id) }}" class="btn btn-sm btn-outline-secondary">Show</a>
                                    <a href="{{ route('books.edit', $b->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                                    <form action="{{ route('books.destroy', $b->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin mau hapus buku ini?')">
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

            <div class="mt-3">
                {{ $books->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

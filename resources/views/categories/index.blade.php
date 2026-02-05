@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Categories</h1>
        <div class="muted">Kelola kategori buku.</div>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Category</a>
</div>

<div class="card">
    <div class="card-body">
        @if($categories->count() === 0)
            <div class="muted">Belum ada kategori.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th style="width: 160px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $c)
                            <tr>
                                <td class="fw-semibold">{{ $c->id }}</td>
                                <td class="fw-semibold">{{ $c->name }}</td>
                                <td class="muted">{{ $c->description ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('categories.edit', $c->id) }}" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $c->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin mau hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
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

@extends('layouts.app')

@section('title', 'Edit Borrowing')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Edit Borrowing</h1>
        <div class="muted">Ubah data peminjaman & jumlah buku yang dipinjam.</div>
    </div>

    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

{{-- ALERT ERROR --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Member</label>
                    <select name="member_id" class="form-select" required>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}"
                                {{ old('member_id', $borrowing->member_id) == $m->id ? 'selected' : '' }}>
                                {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" class="form-control"
                           value="{{ old('borrow_date', $borrowing->borrow_date) }}" required>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-semibold">Pilih Buku</div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addRowBtn">
                    + Tambah Baris
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60%;">Buku</th>
                            <th style="width: 20%;">Qty</th>
                            <th style="width: 20%;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="rows">
                        @php
                            // kalau ada old input (habis error), pakai itu
                            $oldBooks = old('books');
                            $oldQtys  = old('quantities');

                            // kalau tidak ada old input, pakai data detail existing
                            $details = $borrowing->details ?? collect();
                        @endphp

                        @if(is_array($oldBooks))
                            @foreach($oldBooks as $i => $bookId)
                                <tr>
                                    <td>
                                        <select name="books[]" class="form-select">
                                            <option value="">-- pilih buku --</option>
                                            @foreach($books as $b)
                                                <option value="{{ $b->id }}" {{ (string)$bookId === (string)$b->id ? 'selected' : '' }}>
                                                    {{ $b->title }} — {{ $b->author }} (stok: {{ $b->stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="quantities[]" class="form-control" min="1"
                                               value="{{ $oldQtys[$i] ?? 1 }}">
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger removeRowBtn">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            @foreach($details as $d)
                                <tr>
                                    <td>
                                        <select name="books[]" class="form-select">
                                            <option value="">-- pilih buku --</option>
                                            @foreach($books as $b)
                                                <option value="{{ $b->id }}" {{ (string)$d->book_id === (string)$b->id ? 'selected' : '' }}>
                                                    {{ $b->title }} — {{ $b->author }} (stok: {{ $b->stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="quantities[]" class="form-control" min="1"
                                               value="{{ old('quantities.0') ? '' : $d->quantity }}">
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger removeRowBtn">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach

                            {{-- kalau detail kosong, kasih 1 row default --}}
                            @if($details->count() === 0)
                                <tr>
                                    <td>
                                        <select name="books[]" class="form-select">
                                            <option value="">-- pilih buku --</option>
                                            @foreach($books as $b)
                                                <option value="{{ $b->id }}">
                                                    {{ $b->title }} — {{ $b->author }} (stok: {{ $b->stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="quantities[]" class="form-control" min="1" value="1">
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger removeRowBtn">Hapus</button>
                                    </td>
                                </tr>
                            @endif
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('borrowings.show', $borrowing->id) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

{{-- row template (hidden) --}}
<template id="rowTemplate">
    <tr>
        <td>
            <select name="books[]" class="form-select">
                <option value="">-- pilih buku --</option>
                @foreach($books as $b)
                    <option value="{{ $b->id }}">
                        {{ $b->title }} — {{ $b->author }} (stok: {{ $b->stock }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" name="quantities[]" class="form-control" min="1" value="1">
        </td>
        <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger removeRowBtn">Hapus</button>
        </td>
    </tr>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.getElementById('rows');
    const addRowBtn = document.getElementById('addRowBtn');
    const tpl = document.getElementById('rowTemplate');

    function bindRemoveButtons() {
        rows.querySelectorAll('.removeRowBtn').forEach(btn => {
            btn.onclick = () => {
                const tr = btn.closest('tr');
                tr.remove();

                // jaga minimal 1 baris
                if (rows.children.length === 0) {
                    rows.appendChild(tpl.content.cloneNode(true));
                    bindRemoveButtons();
                }
            };
        });
    }

    addRowBtn.addEventListener('click', function () {
        rows.appendChild(tpl.content.cloneNode(true));
        bindRemoveButtons();
    });

    bindRemoveButtons();
});
</script>
@endsection

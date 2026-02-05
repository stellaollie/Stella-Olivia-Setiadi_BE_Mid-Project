@extends('layouts.app')

@section('title', 'Tambah Borrowing')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Tambah Borrowing</h1>
        <div class="muted">Pilih member, tanggal pinjam, dan buku yang dipinjam.</div>
    </div>
    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Ada error:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('borrowings.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Member</label>
                    <select name="member_id" class="form-select" required>
                        <option value="">-- Pilih member --</option>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->member_code ?? '' }} - {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Borrow Date</label>
                    <input type="date" name="borrow_date" class="form-control"
                           value="{{ old('borrow_date', now()->toDateString()) }}" required>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-bold">Buku yang dipinjam</div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddRow">+ Tambah Baris</button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" id="booksTable">
                    <thead>
                        <tr>
                            <th style="width: 60%;">Buku</th>
                            <th style="width: 20%;">Qty</th>
                            <th style="width: 20%;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $oldBooks = old('books', [null]);
                            $oldQtys  = old('quantities', [1]);
                        @endphp

                        @foreach($oldBooks as $i => $val)
                        <tr>
                            <td>
                                <select name="books[]" class="form-select">
                                    <option value="">-- Pilih buku --</option>
                                    @foreach($books as $b)
                                        <option value="{{ $b->id }}" {{ (string)$val === (string)$b->id ? 'selected' : '' }}>
                                            {{ $b->title }} (stok: {{ $b->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="quantities[]" class="form-control"
                                       min="1" value="{{ $oldQtys[$i] ?? 1 }}">
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger btnRemoveRow">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#booksTable tbody');
    const btnAddRow = document.getElementById('btnAddRow');

    function rowTemplate() {
        return `
        <tr>
            <td>
                <select name="books[]" class="form-select">
                    <option value="">-- Pilih buku --</option>
                    @foreach($books as $b)
                        <option value="{{ $b->id }}">{{ $b->title }} (stok: {{ $b->stock }})</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="quantities[]" class="form-control" min="1" value="1">
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger btnRemoveRow">Hapus</button>
            </td>
        </tr>`;
    }

    btnAddRow.addEventListener('click', function () {
        tableBody.insertAdjacentHTML('beforeend', rowTemplate());
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btnRemoveRow')) {
            const row = e.target.closest('tr');
            // biar minimal 1 row tetap ada
            if (tableBody.querySelectorAll('tr').length > 1) row.remove();
        }
    });
});
</script>
@endsection

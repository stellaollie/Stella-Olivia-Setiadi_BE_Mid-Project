@extends('layouts.app')

@section('title', 'Members')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Members</h1>
        <div class="muted">Kelola data anggota perpustakaan.</div>
    </div>
    <a href="{{ route('members.create') }}" class="btn btn-primary">Tambah Member</a>
</div>

<div class="card">
    <div class="card-body">
        @if($members->count() === 0)
            <div class="muted">Belum ada anggota.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th style="width: 120px;">Kode</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th style="width: 130px;">Join Date</th>
                            <th style="width: 220px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $m)
                            <tr>
                                <td class="fw-semibold">{{ $m->id }}</td>
                                <td class="fw-semibold">{{ $m->member_code }}</td>
                                <td class="fw-semibold">{{ $m->name }}</td>
                                <td class="muted">{{ $m->email ?? '-' }}</td>
                                <td class="muted">{{ $m->phone ?? '-' }}</td>
                                <td>{{ $m->join_date ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('members.show', $m->id) }}" class="btn btn-sm btn-outline-secondary">Show</a>
                                    <a href="{{ route('members.edit', $m->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                                    <form action="{{ route('members.destroy', $m->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin mau hapus member ini?')">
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

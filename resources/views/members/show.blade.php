@extends('layouts.app')

@section('title', 'Member Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Member Detail</h1>
        <div class="muted">{{ $member->member_code }} • {{ $member->name }}</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="muted">Kode Member</div>
                <div class="fw-semibold">{{ $member->member_code }}</div>
            </div>
            <div class="col-12 col-md-4">
                <div class="muted">Nama</div>
                <div class="fw-semibold">{{ $member->name }}</div>
            </div>
            <div class="col-12 col-md-4">
                <div class="muted">Join Date</div>
                <div class="fw-semibold">{{ $member->join_date ?? '-' }}</div>
            </div>

            <div class="col-12 col-md-6">
                <div class="muted">Email</div>
                <div class="fw-semibold">{{ $member->email ?? '-' }}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="muted">Phone</div>
                <div class="fw-semibold">{{ $member->phone ?? '-' }}</div>
            </div>

            <div class="col-12">
                <div class="muted">Address</div>
                <div class="fw-semibold">{{ $member->address ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

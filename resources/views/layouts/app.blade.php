<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>

    <!-- Bootstrap (tanpa font/icon tambahan biar natural) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f7f7f8; }
        .container-max { max-width: 1050px; }
        .navbar { border-bottom: 1px solid #e5e7eb; background: #fff !important; }
        .nav-link { color: #111827 !important; font-weight: 500; }
        .nav-link:hover { color: #2563eb !important; }
        .card { border: 1px solid #e5e7eb; border-radius: 12px; }
        .card-title { margin: 0; }
        .muted { color: #6b7280; }
        .badge-status { padding: .35rem .6rem; border-radius: 999px; font-weight: 600; }
        .badge-borrowed { background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; }
        .badge-returned { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        footer { color: #6b7280; }
        .btn { border-radius: 10px; font-weight: 600; }
        .table thead th { color: #374151; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container container-max py-1">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Library System</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Books</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('members.index') }}">Members</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('borrowings.index') }}">Borrowings</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container container-max my-4">
    @if(session('success'))
        <div class="alert alert-success border-0">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0">
            <div class="fw-semibold mb-1">Terjadi error:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center py-4">
    <small>© {{ date('Y') }} Library System</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

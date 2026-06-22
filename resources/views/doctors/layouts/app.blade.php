<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Doctors')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; color: #333; font-size: .95rem; }

        .navbar { border-bottom: 1px solid #e5e7eb; }
        .navbar-brand { font-weight: 600; color: #374151; }
        .nav-link { color: #6b7280 !important; }
        .nav-link:hover, .nav-link.active { color: #111 !important; }

        .page-top { border-bottom: 1px solid #e5e7eb; background: #fff; padding: 1rem 0; margin-bottom: 1.75rem; }
        .page-top h5 { font-weight: 600; color: #1f2937; margin: 0; }
        .page-top small { color: #9ca3af; }

        .card { border: 1px solid #e5e7eb; border-radius: 10px; box-shadow: none; }

        .table thead th { font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; color: #6b7280; border-bottom: 2px solid #e5e7eb; background: #f9fafb; }
        .table td { vertical-align: middle; color: #374151; border-color: #f3f4f6; }
        .table-hover tbody tr:hover { background: #fafafa; }

        .badge-active   { background: #d1fae5; color: #065f46; font-weight: 500; }
        .badge-inactive { background: #f3f4f6; color: #6b7280; font-weight: 500; }

        .btn-action-view   { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .btn-action-edit   { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
        .btn-action-delete { background: #fff1f2; color: #9f1239; border: 1px solid #fecdd3; }
        .btn-action-view:hover   { background: #dbeafe; color: #1d4ed8; }
        .btn-action-edit:hover   { background: #fef3c7; color: #78350f; }
        .btn-action-delete:hover { background: #ffe4e6; color: #881337; }

        .form-control, .form-select { border-color: #d1d5db; border-radius: 7px; font-size: .92rem; }
        .form-control:focus, .form-select:focus { border-color: #9ca3af; box-shadow: 0 0 0 3px rgba(156,163,175,.15); }
        .form-label { font-weight: 500; color: #374151; font-size: .88rem; }

        .doctor-card-grid { display: none; }
        @media (max-width: 767.98px) {
            .doctor-table-wrap { display: none; }
            .doctor-card-grid  { display: block; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="{{ route('doctors.index') }}">
            <i class="bi bi-clipboard2-pulse me-2 text-secondary"></i>Doctors
        </a>
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link px-3" href="{{ route('doctors.index') }}">
                        <i class="bi bi-list-ul me-1"></i>All Doctors
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="{{ route('doctors.create') }}">
                        <i class="bi bi-plus me-1"></i>Add Doctor
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="page-top">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5>@yield('page-title')</h5>
            <small>@yield('page-subtitle')</small>
        </div>
        @yield('page-actions')
    </div>
</div>

<div class="container pb-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show py-2 mb-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

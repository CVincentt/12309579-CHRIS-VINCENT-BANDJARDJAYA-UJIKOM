<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Inventaris')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #eef6ff 0%, #f8fafc 100%);
            min-height: 100vh;
            color: #111827;
        }

        .sidebar {
            min-height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #111827 100%);
            color: #cbd5e1;
            box-shadow: 10px 0 45px rgba(15, 23, 42, 0.12);
        }

        .sidebar h4 {
            color: #e0f2fe;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 1.75rem 1.75rem 1rem;
            margin-bottom: 0;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            padding: 0.95rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #f8fafc;
            border-left-color: #38bdf8;
        }

        .sidebar a.active {
            background-color: rgba(59, 130, 246, 0.16);
            color: #eff6ff;
            border-left-color: #38bdf8;
            font-weight: 600;
        }

        .sidebar a.active i,
        .sidebar a:hover i {
            color: #38bdf8;
        }

        .content-area {
            flex-grow: 1;
            min-height: 100vh;
            background: #f8fbff;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
            backdrop-filter: blur(16px);
            z-index: 10;
        }

        .navbar .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 12px 22px rgba(37, 99, 235, 0.18);
        }

        .navbar .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .container-fluid {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem;
        }

        .content-shell {
            padding: 2rem 0;
        }

        .content-wrapper {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.12);
            min-height: calc(100vh - 200px);
        }

        .alert {
            border-radius: 18px;
            border: none;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .card {
            border-radius: 20px;
        }

        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            color: #334155;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        }

        .table th,
        .table td {
            padding: 1rem 1rem;
            vertical-align: middle;
            border-top: 1px solid rgba(148, 163, 184, 0.18);
        }

        .table thead th {
            font-weight: 700;
            color: #0f172a;
            background: #f8fbff;
            border-top: none;
            border-bottom: 1px solid rgba(148, 163, 184, 0.24);
            letter-spacing: 0.02em;
            text-transform: uppercase;
            font-size: 0.88rem;
        }

        .table tbody tr {
            transition: background-color 0.15s ease;
        }

        .table tbody tr:hover {
            background: #f1f5ff;
        }

        .table td {
            color: #475569;
            font-weight: 500;
        }

        .table .text-center {
            text-align: center !important;
        }

        .table a.btn,
        .table button.btn {
            padding: 0.45rem 0.85rem;
            font-size: 0.85rem;
            margin: 0;
            white-space: nowrap;
        }

        .table .btn + .btn {
            margin-left: 0.35rem;
        }

        .table td .d-flex,
        .table td .btn-group,
        .table td .btn-toolbar {
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .table-responsive {
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 1rem;
            padding: 0.35rem;
            background: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.02);
            overflow: auto;
        }

        .table-responsive table {
            margin-bottom: 0;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8fbff;
        }

        .table-bordered th,
        .table-bordered td {
            border-left: 1px solid rgba(148, 163, 184, 0.18);
        }

        .table-bordered th:first-child,
        .table-bordered td:first-child {
            border-left: none;
        }

        .table-bordered td:last-child,
        .table-bordered th:last-child {
            border-right: none;
        }

        .table a.btn {
            padding: 0.55rem 0.85rem;
            font-size: 0.85rem;
        }

        .btn-close {
            opacity: 0.6;
        }

        .btn-close:hover {
            opacity: 0.9;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: fixed;
                z-index: 1050;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            body {
                padding-left: 0;
            }
        }
    </style>
</head>

<body class="d-flex">

    <div class="sidebar d-flex flex-column">
        <h4>IncenTaris</h4>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>
                Dashboard</a>
            <a href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>
                Categories</a>
            <a href="{{ route('admin.items.index') }}"
                class="{{ request()->routeIs('admin.items.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>
                Items</a>
            <a href="{{ route('admin.users.index') }}"
                class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>
                Users</a>
        @else
            <a href="{{ route('staff.dashboard') }}"
                class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>
                Dashboard</a>
            <a href="{{ route('staff.items.index') }}"
                class="{{ request()->routeIs('staff.items.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>
                Items</a>
            <a href="{{ route('staff.lendings.index') }}"
                class="{{ request()->routeIs('staff.lendings.*') ? 'active' : '' }}"><i
                    class="bi bi-arrow-left-right me-2"></i> Lending</a>
            <a href="{{ route('staff.users.edit') }}"
                class="{{ request()->routeIs('staff.users.*') ? 'active' : '' }}"><i
                    class="bi bi-person-circle me-2"></i> Akun Saya</a>
        @endif
    </div>

    <div class="content-area d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 shadow-sm">
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 fw-semibold text-lg d-flex align-items-center">
                    <i class="bi bi-person-circle me-2 text-muted"></i>
                    {{ auth()->user()->name }}
                    <span class="badge bg-light text-dark ms-2">{{ ucfirst(auth()->user()->role) }}</span>
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary px-4 py-1.5 rounded-lg fw-medium shadow-sm" style="background-color: #3b82f6; border-color: #3b82f6;">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </nav>

        <div class="container-fluid content-shell">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('deleted_lending'))
                <div class="card border-danger shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title text-danger mb-1">Hapus Data Peminjaman</h5>
                            <p class="card-text mb-0">{{ session('deleted_lending') }}</p>
                        </div>
                        <button type="button" class="btn-close" aria-label="Close" onclick="this.closest('.card').remove();"></button>
                    </div>
                </div>
            @endif
            @if (session('deleted'))
                <div class="card border-danger shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title text-danger mb-1">Hapus Berhasil</h5>
                            <p class="card-text mb-0">{{ session('deleted') }}</p>
                        </div>
                        <button type="button" class="btn-close" aria-label="Close" onclick="this.closest('.card').remove();"></button>
                    </div>
                </div>
            @endif

            <div class="content-wrapper p-4 p-md-5">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>

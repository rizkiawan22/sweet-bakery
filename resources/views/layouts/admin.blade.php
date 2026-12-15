<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Sweet Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2B1A12;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #3E2316;
            color: #FFFDF9;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
        }
        .sidebar-brand {
            padding: 0 0.75rem 1.5rem;
            border-bottom: 1px solid rgba(255, 253, 249, 0.12);
            margin-bottom: 1.5rem;
        }
        .nav-link-admin {
            color: rgba(255, 253, 249, 0.78);
            padding: 0.75rem 1rem;
            border-radius: 12px;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-link-admin:hover {
            background-color: rgba(255, 253, 249, 0.1);
            color: #FFFDF9;
        }
        .nav-link-admin.active {
            background-color: #D4A843;
            color: #2B1A12;
            font-weight: 700;
        }
        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .admin-pill {
            background-color: #EFE5D5;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .card-sweet {
            background-color: #FFFDF9;
            border: 1px solid #EFE5D5;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(43, 26, 18, 0.04);
        }
        .btn-gold {
            background-color: #D4A843;
            color: #2B1A12;
            font-weight: 600;
            border-radius: 10px;
            border: none;
        }
        .btn-gold:hover {
            background-color: #C29632;
            color: #2B1A12;
        }
        .btn-brown {
            background-color: #4A2C1D;
            color: #FFFDF9;
            font-weight: 600;
            border-radius: 10px;
            border: none;
        }
        .btn-brown:hover {
            background-color: #361F14;
            color: #FFFDF9;
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <h4 class="font-serif fw-bold mb-0">🍪 Sweet Bakery</h4>
        <small class="text-warning opacity-75">Admin Panel</small>
    </div>

    <nav class="flex-grow-1">
        <a href="{{ route('admin.dashboard') }}" class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="nav-link-admin {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i>
            <div>
                <div class="lh-1">Manajemen Produk</div>
                <small style="font-size: 11px; opacity: 0.8;">Product CRUD</small>
            </div>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="nav-link-admin {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <div>
                <div class="lh-1">Manajemen Pesanan</div>
                <small style="font-size: 11px; opacity: 0.8;">Order Management</small>
            </div>
        </a>
        <a href="{{ route('admin.customers.index') }}" class="nav-link-admin {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Daftar Pelanggan</span>
        </a>
        <a href="{{ route('admin.admins.index') }}" class="nav-link-admin {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Kelola Admin</span>
        </a>
    </nav>

    <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto pt-3 border-top border-light border-opacity-10">
        @csrf
        <button type="submit" class="btn w-100 text-start d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                style="background-color: rgba(255, 107, 107, 0.15); color: #FF8E8E; font-weight: 600; border: 1px solid rgba(255, 107, 107, 0.3);"
                onmouseover="this.style.backgroundColor='#DC3545'; this.style.color='#FFFDF9';"
                onmouseout="this.style.backgroundColor='rgba(255, 107, 107, 0.15)'; this.style.color='#FF8E8E';">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar</span>
        </button>
    </form>
</aside>

<main class="main-content">
    <div class="topbar">
        <h2 class="font-serif fw-bold mb-0">@yield('page_title')</h2>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ now()->format('d.m.Y') }}</span>
            <div class="admin-pill">
                <i class="bi bi-person-circle me-1"></i> {{ auth('admin')->user()->nama_admin }}
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · Safar Adventure</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/safar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
@php
    $menuOperasional = [
        ['label' => 'Booking Cepat', 'icon' => 'zap', 'route' => 'booking-cepat.create', 'aktif' => 'booking-cepat.*'],
        ['label' => 'Daftar Booking', 'icon' => 'list', 'route' => 'booking.index', 'aktif' => 'booking.*'],
        ['label' => 'Pengambilan', 'icon' => 'arrow-up-right', 'route' => 'pengambilan.index', 'aktif' => 'pengambilan.*'],
        ['label' => 'Pengembalian', 'icon' => 'arrow-down-left', 'route' => 'pengembalian.index', 'aktif' => 'pengembalian.*'],
        ['label' => 'Data Alat', 'icon' => 'package', 'route' => 'alat.index', 'aktif' => 'alat.*'],
    ];
    $menuAdmin = [
        ['label' => 'Dashboard', 'icon' => 'layout-grid', 'route' => 'dashboard'],
        ['label' => 'Keuangan', 'icon' => 'wallet', 'route' => 'keuangan.index', 'aktif' => 'keuangan.*'],
        ['label' => 'Budget', 'icon' => 'pie-chart', 'route' => 'budget.index', 'aktif' => 'budget.*'],
        ['label' => 'Laporan', 'icon' => 'file-text', 'route' => 'laporan.index', 'aktif' => 'laporan.*'],
        ['label' => 'Feedback', 'icon' => 'message-circle', 'route' => 'feedback.index', 'aktif' => 'feedback.*'],
        ['label' => 'Akun Pengguna', 'icon' => 'users', 'route' => 'pengguna.index', 'aktif' => 'pengguna.*'],
        ['label' => 'Audit Trail', 'icon' => 'file-search', 'route' => 'audit-trail.index', 'aktif' => 'audit-trail.*'],
    ];
    $peran = auth()->user()->role === 'admin' ? 'Admin' : 'Petugas';
@endphp

<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-inner">
            <img class="sidebar-logo" src="{{ asset('assets/images/logo-safar.svg') }}" alt="Safar Adventure">

            <p class="sidebar-workspace">Workspace Toko</p>

            <p class="sidebar-group">Operasional</p>
            <nav class="sidebar-nav">
                @foreach ($menuOperasional as $menu)
                    <a href="{{ $menu['route'] ? route($menu['route']) : '#' }}"
                       class="sidebar-link {{ $menu['route'] && request()->routeIs($menu['aktif'] ?? $menu['route']) ? 'active' : '' }}">
                        <i data-lucide="{{ $menu['icon'] }}"></i>
                        <span>{{ $menu['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            @if (auth()->user()->role === 'admin')
                <p class="sidebar-group">Pemilik / Admin</p>
                <nav class="sidebar-nav">
                    @foreach ($menuAdmin as $menu)
                        <a href="{{ $menu['route'] ? route($menu['route']) : '#' }}"
                           class="sidebar-link {{ $menu['route'] && request()->routeIs($menu['aktif'] ?? $menu['route']) ? 'active' : '' }}">
                            <i data-lucide="{{ $menu['icon'] }}"></i>
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="sidebar-cta">
                <p class="sidebar-cta-title">Pelanggan sudah sepakat?</p>
                <p class="sidebar-cta-text">Kunci alatnya dulu supaya tidak double booking</p>
                <a href="{{ route('booking-cepat.create') }}" class="btn btn-primary btn-sm">Booking Cepat</a>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link sidebar-logout">
                    <i data-lucide="log-out"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main">
        <header class="topbar">
            <button type="button" class="topbar-menu" id="menuToggle">
                <i data-lucide="menu"></i>
                <span>Menu</span>
            </button>
            <form class="topbar-search" action="{{ route('cari') }}" method="GET">
                <i data-lucide="search"></i>
                <input type="search" name="q" value="{{ request()->routeIs('cari') ? request('q') : '' }}" placeholder="Cari booking atau alat...">
            </form>
            <span class="topbar-stat">{{ $unitDisewaTopbar }} / {{ $totalUnitTopbar }} unit sedang disewa</span>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('audit-trail.index') }}" class="topbar-button">Aktivitas</a>
            @endif
            <span class="topbar-user">{{ auth()->user()->name }} · {{ $peran }}</span>
        </header>

        <main class="content">
            <p class="breadcrumb">@yield('breadcrumb')</p>
            <h1 class="page-title">@yield('title')</h1>
            <p class="page-subtitle">@yield('subtitle')</p>

            @if (session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif

            @if (session('gagal'))
                <div class="alert alert-danger">{{ session('gagal') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
<script>
    lucide.createIcons();

    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        backdrop.classList.toggle('show');
    }

    document.getElementById('menuToggle').addEventListener('click', toggleSidebar);
    backdrop.addEventListener('click', toggleSidebar);
</script>
@stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Azka Jaya</title>
    @php
        $customLogoUrl = !empty($storeSettings['store_logo'])
            ? asset('storage/' . $storeSettings['store_logo'])
            : (file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : null);
    @endphp
    <link rel="icon" href="{{ $customLogoUrl ?? asset('images/placeholder-product.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="aj-mobile-admin-bar">
        <span style="font-family: 'Playfair Display', serif; font-weight: 700; letter-spacing: 0.08em;">AZKA JAYA ADMIN</span>
        <button type="button" class="aj-btn aj-btn-yellow aj-btn-sm" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
            Menu
        </button>
    </div>

    <div class="aj-admin-shell">
        <aside id="adminSidebar" class="aj-sidebar">
            <div class="aj-sidebar-brand">
                @if($customLogoUrl)
                    <img src="{{ $customLogoUrl }}" alt="Logo Azka Jaya" style="width: 34px; height: 34px; object-fit: contain; border-radius: 6px; background: #FFFCF5; padding: 2px;">
                @else
                    <span class="aj-sidebar-bar"></span>
                @endif
                <div>
                    <span class="aj-sidebar-title">AZKA JAYA</span>
                    <span class="aj-sidebar-sub">Admin Panel</span>
                </div>
            </div>

            <nav class="aj-sidebar-nav" aria-label="Menu Admin">
                <a href="{{ route('admin.dashboard') }}" class="aj-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    Manajemen Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    Kategori Produk
                </a>
                <a href="{{ route('admin.stock-in.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.stock-in.*') ? 'active' : '' }}">
                    Barang Masuk
                </a>
                <a href="{{ route('admin.stock-out.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.stock-out.*') ? 'active' : '' }}">
                    Barang Keluar
                </a>
                <a href="{{ route('admin.history.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.history.*') ? 'active' : '' }}">
                    Riwayat Inventaris
                </a>
                <a href="{{ route('admin.reports.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    Laporan
                </a>
                <a href="{{ route('admin.settings.index') }}" class="aj-sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    Pengaturan
                </a>
            </nav>

            <div class="aj-sidebar-footer">
                <a href="{{ route('home') }}" target="_blank" class="aj-sidebar-link" style="background: rgba(255,252,245,0.08);">
                    Lihat Website Publik &nearr;
                </a>
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 4px 8px;">
                    <div>
                        <div style="font-size: 0.84rem; font-weight: 600;">{{ auth()->user()->name }}</div>
                        <div style="font-size: 0.7rem; color: rgba(255,252,245,0.68);">Administrator</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="aj-btn aj-btn-yellow aj-btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="aj-admin-main">
            <header class="aj-admin-header">
                <div>
                    <h1 class="aj-admin-title">@yield('page_title', 'Dashboard')</h1>
                    <p class="aj-admin-subtitle">@yield('page_subtitle', 'Ringkasan inventaris Toko Oleh-Oleh Azka Jaya')</p>
                </div>
                <div class="aj-no-print" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span style="font-size: 0.82rem; color: var(--aj-muted);">{{ now()->translatedFormat('d M Y') }}</span>
                    @yield('header_actions')
                </div>
            </header>

            @if(session('success'))
                <div class="aj-alert aj-alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="aj-alert aj-alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="aj-alert aj-alert-danger">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>

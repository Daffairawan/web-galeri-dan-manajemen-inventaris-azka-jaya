<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($storeSettings['store_name'] ?? 'Azka Jaya') . ' - Oleh-Oleh Khas Lampung')</title>
    @php
        $customLogoUrl = !empty($storeSettings['store_logo'])
            ? asset('storage/' . $storeSettings['store_logo'])
            : (file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : null);
    @endphp
    <link rel="icon" href="{{ $customLogoUrl ?? asset('images/placeholder-product.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/azkajaya.css') }}">
</head>
<body>
    <header class="aj-navbar">
        <div class="aj-container aj-navbar-inner">
            <a href="{{ route('home') }}" class="aj-brand">
                <span class="aj-brand-icon" style="{{ $customLogoUrl ? 'background: transparent; border: none;' : '' }}">
                    @if($customLogoUrl)
                        <img src="{{ $customLogoUrl }}" alt="{{ $storeSettings['store_name'] ?? 'Azka Jaya' }}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 8px;">
                    @else
                        @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 26])
                    @endif
                </span>
                <span class="aj-brand-text">
                    <span class="aj-brand-title">AZKA JAYA</span>
                    <span class="aj-brand-sub">{{ $storeSettings['store_tagline'] ?? 'Oleh-Oleh Khas Lampung' }}</span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama">
                <ul class="aj-nav-links">
                    <li>
                        <a href="{{ route('home') }}" class="aj-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index') }}" class="aj-nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                            Katalog Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="aj-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="aj-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Kontak
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="aj-nav-actions">
                <form action="{{ route('catalog.index') }}" method="GET" class="aj-nav-search" role="search">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk..."
                        aria-label="Cari produk"
                    >
                    <button type="submit" aria-label="Cari">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                    </button>
                </form>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="aj-btn aj-btn-primary aj-btn-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="aj-btn aj-btn-primary aj-btn-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Masuk
                    </a>
                @endauth
            </div>

            <button
                type="button"
                class="aj-mobile-toggle"
                aria-label="Buka Menu"
                onclick="document.getElementById('ajMobileMenu').classList.toggle('open')"
            >
                &#9776; Menu
            </button>
        </div>

        <div id="ajMobileMenu" class="aj-mobile-menu">
            <form action="{{ route('catalog.index') }}" method="GET" class="aj-nav-search" style="width: 100%; justify-content: space-between; margin-bottom: 6px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari oleh-oleh Lampung..." style="width: 100%;">
                <button type="submit" aria-label="Cari">&#128269;</button>
            </form>
            <a href="{{ route('home') }}" class="aj-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('catalog.index') }}" class="aj-nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}">Katalog Produk</a>
            <a href="{{ route('about') }}" class="aj-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
            <a href="{{ route('contact') }}" class="aj-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="aj-btn aj-btn-primary aj-btn-sm">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" class="aj-btn aj-btn-primary aj-btn-sm">Masuk Admin</a>
            @endauth
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="aj-footer-wrap">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-bl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container">
            <div class="aj-footer-grid">
                <div>
                    <div class="aj-brand" style="margin-bottom: 14px;">
                        <span class="aj-brand-icon" style="background-color: {{ $customLogoUrl ? '#FFFCF5' : 'var(--aj-yellow)' }};">
                            @if($customLogoUrl)
                                <img src="{{ $customLogoUrl }}" alt="{{ $storeSettings['store_name'] ?? 'Azka Jaya' }}" style="width: 34px; height: 34px; object-fit: contain; border-radius: 6px;">
                            @else
                                @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 24])
                            @endif
                        </span>
                        <span class="aj-brand-text">
                            <span class="aj-brand-title" style="color: #FFFCF5;">AZKA JAYA</span>
                            <span class="aj-brand-sub" style="color: var(--aj-yellow-soft);">{{ $storeSettings['store_tagline'] ?? 'Oleh-Oleh Khas Lampung' }}</span>
                        </span>
                    </div>
                    <p style="font-size: 0.88rem; margin: 0; color: rgba(255, 252, 245, 0.82); max-width: 300px;">
                        {{ $storeSettings['store_description'] ?? 'Toko oleh-oleh khas Lampung dengan pilihan keripik pisang, kopi robusta, sambal tempoyak, dan cinderamata pilihan.' }}
                    </p>
                </div>

                <div>
                    <h4 class="aj-footer-heading">Navigasi</h4>
                    <ul class="aj-footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="aj-footer-heading">Alamat &amp; Kontak</h4>
                    <ul class="aj-footer-links" style="color: rgba(255, 252, 245, 0.84);">
                        <li>{{ $storeSettings['address'] ?? 'Jl. Raden Intan No. 45, Bandar Lampung' }}</li>
                        <li>WhatsApp: {{ $storeSettings['whatsapp'] ?? '+62 812-7890-4455' }}</li>
                        <li>Buka: {{ $storeSettings['opening_hours'] ?? 'Setiap Hari, 08.00 - 21.00 WIB' }}</li>
                    </ul>
                </div>

                <div>
                    <h4 class="aj-footer-heading">Ikuti Kami</h4>
                    <ul class="aj-footer-links" style="color: rgba(255, 252, 245, 0.84);">
                        @if(!empty($storeSettings['instagram']))
                            <li>Instagram: {{ $storeSettings['instagram'] }}</li>
                        @endif
                        @if(!empty($storeSettings['tiktok']))
                            <li>TikTok: {{ $storeSettings['tiktok'] }}</li>
                        @endif
                        <li><a href="{{ route('login') }}" style="color: var(--aj-yellow-soft);">Portal Admin</a></li>
                    </ul>
                </div>
            </div>

            <div class="aj-footer-bottom">
                <span>&copy; {{ date('Y') }} Toko Oleh-Oleh {{ $storeSettings['store_name'] ?? 'Azka Jaya' }}. Seluruh hak cipta dilindungi.</span>
                <span>Modern Tropical &bull; Bandar Lampung</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reveals = document.querySelectorAll('.aj-reveal');
            if (!('IntersectionObserver' in window)) {
                reveals.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            reveals.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Azka Jaya</title>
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
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background-color: var(--aj-cream);">
    <div style="width: 100%; max-width: 420px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <a href="{{ route('home') }}" class="aj-brand" style="justify-content: center;">
                @if($customLogoUrl)
                    <img src="{{ $customLogoUrl }}" alt="Logo Azka Jaya" style="width: 44px; height: 44px; object-fit: contain; border-radius: 10px;">
                @else
                    <span class="aj-brand-bar"></span>
                @endif
                <span class="aj-brand-text" style="text-align: left;">
                    <span class="aj-brand-title">AZKA JAYA</span>
                    <span class="aj-brand-sub">Portal Admin Inventaris</span>
                </span>
            </a>
        </div>

        <div class="aj-detail-card">
            <h1 style="font-size: 1.65rem; margin: 0 0 6px;">Masuk ke Dashboard</h1>
            <p style="font-size: 0.88rem; color: var(--aj-muted); margin: 0 0 22px;">
                Kelola katalog produk, stok barang masuk/keluar, dan laporan Toko Azka Jaya.
            </p>

            @if(session('error'))
                <div style="padding: 10px 14px; border-radius: 6px; background: var(--aj-danger-bg); color: var(--aj-danger-text); font-size: 0.86rem; margin-bottom: 16px;">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div style="padding: 10px 14px; border-radius: 6px; background: var(--aj-success-bg); color: var(--aj-success-text); font-size: 0.86rem; margin-bottom: 16px;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div style="margin-bottom: 16px;">
                    <label for="login" class="aj-filter-label" style="margin-bottom: 6px;">Email atau Username</label>
                    <input
                        type="text"
                        id="login"
                        name="login"
                        value="{{ old('login') }}"
                        placeholder="admin@azkajaya.id atau admin"
                        class="aj-input"
                        required
                        autofocus
                    >
                    @error('login')
                        <div style="color: var(--aj-danger-text); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="password" class="aj-filter-label" style="margin-bottom: 6px;">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        class="aj-input"
                        required
                    >
                    @error('password')
                        <div style="color: var(--aj-danger-text); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; color: var(--aj-muted); margin-bottom: 20px; cursor: pointer;">
                    <input type="checkbox" name="remember" style="accent-color: var(--aj-brown);">
                    <span>Ingat sesi saya</span>
                </label>

                <button type="submit" class="aj-btn aj-btn-primary aj-btn-block">Masuk Dashboard</button>
            </form>

            <div style="text-align: center; margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--aj-border);">
                <a href="{{ route('home') }}" style="font-size: 0.85rem; color: var(--aj-coffee); font-weight: 600;">
                    &larr; Kembali ke Website Publik
                </a>
            </div>
        </div>
    </div>
</body>
</html>

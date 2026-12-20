@extends('layouts.public')

@section('title', 'Tentang Kami — Azka Jaya')

@section('content')
    {{-- Banner Tentang Kami --}}
    <section class="aj-page-banner">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tr'])

        <div class="aj-container" style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 24px;">
            <div class="aj-reveal is-visible">
                <span class="aj-pill-badge" style="margin-bottom: 12px;">
                    @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 18])
                    Profil &amp; Warisan Rasa
                </span>
                <h1 class="aj-section-title" style="font-size: clamp(2rem, 3.6vw, 2.75rem); margin: 0;">Tentang Toko Oleh-Oleh Azka Jaya</h1>
            </div>
            <p style="max-width: 440px; font-size: 0.95rem; color: var(--aj-muted); margin: 0;" class="aj-reveal is-visible">
                Merawat cita rasa khas Lampung melalui olahan buah tangan berkualitas, bermitra dengan petani lokal dan pengrajin daerah.
            </p>
        </div>
    </section>

    <div class="aj-wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path d="M0,32 C320,64 680,4 1040,36 C1240,54 1360,24 1440,30 L1440,60 L0,60 Z" fill="#FFFCF5"/>
        </svg>
    </div>

    {{-- Cerita & Profil Editorial --}}
    <section class="aj-section aj-section-warm aj-section-decorated" style="padding-top: 36px;">
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container aj-about-grid">
            <div class="aj-about-frame aj-reveal is-visible">
                <img src="{{ asset('images/cat-kopi-lampung.jpg') }}" alt="Produk Pilihan Toko Azka Jaya Lampung" class="aj-about-img">
            </div>

            <div class="aj-reveal is-visible">
                <span class="aj-eyebrow">Sejarah Singkat Toko</span>
                <h2 class="aj-section-title" style="margin-bottom: 16px;">Dari Dapur Keluarga Menjadi Pusat Oleh-Oleh Pilihan</h2>
                <p style="color: var(--aj-muted); margin-bottom: 14px;">
                    {{ $storeSettings['store_description'] ?? 'Toko oleh-oleh khas Lampung dengan pilihan keripik pisang, kopi robusta, sambal tempoyak, dan cinderamata pilihan untuk keluarga.' }}
                </p>
                <p style="color: var(--aj-muted); margin-bottom: 20px;">
                    Sejak awal berdiri di Bandar Lampung, Azka Jaya berkomitmen menghadirkan produk olahan pisang kepok matang pohon, biji kopi robusta petik merah dari dataran tinggi Liwa, serta tenun tapis hasil karya pengrajin lokal.
                </p>

                <div class="aj-about-features">
                    <div class="aj-about-feature-box">
                        <strong style="color: var(--aj-brown); display: block; margin-bottom: 4px;">100% Produk Lokal Lampung</strong>
                        <span style="font-size: 0.84rem; color: var(--aj-muted);">Mendukung langsung petani pisang, kopi, dan UMKM setempat.</span>
                    </div>
                    <div class="aj-about-feature-box">
                        <strong style="color: var(--aj-brown); display: block; margin-bottom: 4px;">Stok Terdata Akurat</strong>
                        <span style="font-size: 0.84rem; color: var(--aj-muted);">Pengelolaan inventaris modern menjamin kesegaran setiap kemasan.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Komitmen Kualitas --}}
    <section class="aj-section aj-section-soft-yellow aj-section-decorated">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-bl'])

        <div class="aj-container">
            <div style="text-align: center; max-width: 620px; margin: 0 auto 36px;" class="aj-reveal">
                <span class="aj-eyebrow">Komitmen Kami</span>
                <h2 class="aj-section-title">Standar Kualitas Azka Jaya</h2>
            </div>

            <div class="aj-usp-grid aj-reveal">
                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 24])
                    </div>
                    <h3 style="font-size: 1.05rem; margin: 0 0 6px;">Seleksi Bahan Terbaik</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">Hanya pisang kepok, singkong, dan biji kopi grade pilihan yang masuk ke proses produksi.</p>
                </div>

                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 style="font-size: 1.05rem; margin: 0 0 6px;">Pengolahan Higienis</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">Diproduksi di dapur bersih tanpa bahan pengawet berbahaya untuk keamanan keluarga.</p>
                </div>

                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/></svg>
                    </div>
                    <h3 style="font-size: 1.05rem; margin: 0 0 6px;">Transparansi Katalog</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">Pelanggan dapat memeriksa varian, harga, dan stok produk secara langsung sebelum ke toko.</p>
                </div>

                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 style="font-size: 1.05rem; margin: 0 0 6px;">Lokasi Strategis</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">Mudah dijangkau di pusat Kota Bandar Lampung dengan layanan ramah dan cepat.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Ajakan Katalog --}}
    <section class="aj-promo-banner">
        <div class="aj-container" style="text-align: center; max-width: 720px;" class="aj-reveal">
            <h2 class="aj-promo-title">Siap Memilih Buah Tangan Khas Lampung?</h2>
            <p class="aj-promo-desc">
                Telusuri seluruh koleksi keripik pisang, kopi Liwa, sambal, hingga cinderamata khas Lampung di katalog produk kami.
            </p>
            <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-yellow">Jelajahi Katalog Produk &rarr;</a>
        </div>
    </section>
@endsection

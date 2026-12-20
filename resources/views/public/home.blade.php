@extends('layouts.public')

@section('title', 'Azka Jaya — Toko Oleh-Oleh Khas Lampung')

@section('content')
    {{-- 1. Hero Section (Background Gambar Utama Azka Jaya) --}}
    <section class="aj-hero">
        <div class="aj-container">
            <div class="aj-hero-content aj-reveal is-visible">
                <h1 class="aj-hero-title">
                    Rasa Khas Lampung,
                    <span class="highlight">Cerita di Setiap</span>
                    Gigitan.
                </h1>

                <p class="aj-hero-desc">
                    Temukan berbagai oleh-oleh khas Lampung yang lezat dan berkualitas hanya di Toko Azka Jaya.
                </p>

                <div class="aj-hero-actions">
                    <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-primary">
                        Jelajahi Produk &rarr;
                    </a>
                    <a href="{{ route('about') }}" class="aj-btn-play-link">
                        <span class="aj-play-circle">&#9654;</span>
                        <span>Tentang Kami</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Garis Pembatas Gelombang Kuning & Putih Hangat --}}
    <div class="aj-wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 48" preserveAspectRatio="none">
            <path d="M0,14 C320,44 660,0 1020,26 C1220,40 1350,14 1440,22 L1440,48 L0,48 Z" fill="#F5C928"/>
            <path d="M0,26 C340,48 680,10 1040,34 C1240,46 1360,24 1440,32 L1440,48 L0,48 Z" fill="#FFFCF5"/>
        </svg>
    </div>

    {{-- 2. Kategori Produk (6 Kartu Premium) --}}
    <section class="aj-section aj-section-warm aj-section-decorated" style="padding-top: 30px;">
        <svg class="aj-ornament aj-ornament-tl" width="145" height="145" viewBox="0 0 160 160" fill="none" aria-hidden="true" style="opacity: 0.72;">
            <path d="M-15 10C35 20 82 52 108 106C54 96 10 64 -15 10Z" fill="#4E7E2D"/>
            <path d="M-15 10C28 36 66 68 106 104" stroke="#A7C975" stroke-width="1.8"/>
        </svg>
        <svg class="aj-ornament aj-ornament-tr" width="140" height="140" viewBox="0 0 160 160" fill="none" aria-hidden="true" style="opacity: 0.65;">
            <path d="M175 18C125 28 78 60 52 114C106 104 150 72 175 18Z" fill="#4E7E2D"/>
            <path d="M175 18C132 44 94 76 54 112" stroke="#A7C975" stroke-width="1.8"/>
        </svg>

        <div class="aj-container">
            <div style="text-align: center; margin-bottom: 34px;" class="aj-reveal is-visible">
                <div class="aj-heading-lined">
                    <h2 class="aj-section-title">Kategori Produk</h2>
                </div>
                <p style="font-size: 0.94rem; color: var(--aj-muted); margin: 4px 0 0;">
                    Pilih kategori favorit Anda
                </p>
            </div>

            <div class="aj-cat-tropical-grid aj-reveal is-visible">
                @foreach($categories as $category)
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="aj-cat-tropical-card">
                        <svg class="aj-cat-leaf-accent" width="54" height="54" viewBox="0 0 60 60" fill="none" aria-hidden="true">
                            <path d="M0 0C22 4 38 18 46 42C24 38 8 22 0 0Z" fill="#4E7E2D"/>
                        </svg>
                        <svg class="aj-cat-leaf-accent-r" width="46" height="46" viewBox="0 0 60 60" fill="none" aria-hidden="true">
                            <path d="M60 0C38 4 22 18 14 42C36 38 52 22 60 0Z" fill="#689A3F"/>
                        </svg>

                        <div class="aj-cat-tropical-img-wrap">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                        </div>

                        <div class="aj-cat-tropical-footer">
                            <svg class="aj-cat-card-wave" viewBox="0 0 200 32" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,12 C60,28 130,0 200,16 L200,32 L0,32 Z" fill="#F5C928" opacity="0.55"/>
                                <path d="M0,20 C75,32 140,8 200,22 L200,32 L0,32 Z" fill="#D9A84E" opacity="0.35"/>
                            </svg>
                            <h3 class="aj-cat-tropical-name">{{ $category->name }}</h3>
                            <span class="aj-cat-arrow-btn" aria-hidden="true">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Produk Pilihan (4 Kolom dengan Ikon Pisang) --}}
    <section class="aj-section aj-section-cream aj-section-decorated">
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-corner-bl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])
        @include('public.partials.tropical-ornaments', ['variant' => 'chips-scatter-right'])

        <div class="aj-container">
            <div class="aj-section-header aj-reveal">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <span style="width: 48px; height: 48px; border-radius: 14px; background: var(--aj-yellow-soft); display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(86,57,31,0.12);">
                        @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 28])
                    </span>
                    <div>
                        <h2 class="aj-section-title">Produk Pilihan</h2>
                        <p style="font-size: 0.9rem; color: var(--aj-muted); margin: 2px 0 0;">Oleh-oleh terbaik pilihan pelanggan kami</p>
                    </div>
                </div>
                <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-primary aj-btn-sm">
                    Lihat Semua Produk &rarr;
                </a>
            </div>

            <div class="aj-product-grid-4 aj-reveal">
                @foreach($featuredProducts->take(4) as $product)
                    @include('public.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Keunggulan Toko Azka Jaya --}}
    <section class="aj-section aj-section-soft-yellow aj-section-decorated">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tl'])

        <div class="aj-container">
            <div style="text-align: center; max-width: 600px; margin: 0 auto 38px;" class="aj-reveal">
                <span class="aj-eyebrow">Mengapa Memilih Kami</span>
                <h2 class="aj-section-title">Keunggulan Toko Azka Jaya</h2>
                <p style="font-size: 0.94rem; color: var(--aj-muted); margin: 8px 0 0;">
                    Kami menjaga keaslian rasa Lampung dengan standar produksi higienis dan pemantauan stok harian yang teratur.
                </p>
            </div>

            <div class="aj-usp-grid aj-reveal">
                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 24])
                    </div>
                    <h3 style="font-size: 1.08rem; margin: 0 0 8px;">Bahan Baku Lokal Asli</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">
                        Pisang kepok pilihan, biji kopi robusta Liwa, dan rempah segar langsung dari petani Lampung.
                    </p>
                </div>

                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 style="font-size: 1.08rem; margin: 0 0 8px;">Kemasan Higienis &amp; Aman</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">
                        Dikemas kedap udara dan rapi sehingga renyah tahan lama dan aman dibawa perjalanan jauh.
                    </p>
                </div>

                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <h3 style="font-size: 1.08rem; margin: 0 0 8px;">Stok Terpantau Real-Time</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">
                        Ketersediaan barang di katalog selalu diperbarui mengikuti pencatatan inventaris harian toko.
                    </p>
                </div>

                <div class="aj-usp-card">
                    <div class="aj-usp-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <h3 style="font-size: 1.08rem; margin: 0 0 8px;">Rasa Autentik Keluarga</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0;">
                        Diracik dengan resep warisan dapur lokal untuk menjadi buah tangan berkesan bagi keluarga tercinta.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Cerita Singkat Tentang Toko --}}
    <section class="aj-section aj-section-warm aj-section-decorated">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tr'])

        <div class="aj-container aj-about-grid">
            <div class="aj-about-frame aj-reveal">
                <img src="{{ asset('images/cat-keripik-pisang.jpg') }}" alt="Dapur Olahan Azka Jaya Lampung" class="aj-about-img">
            </div>

            <div class="aj-reveal">
                <span class="aj-eyebrow">Cerita Kami</span>
                <h2 class="aj-section-title" style="margin-bottom: 16px;">Merawat Tradisi Rasa Lampung dari Dapur Lokal</h2>
                <p style="font-size: 0.96rem; color: var(--aj-muted); margin-bottom: 14px;">
                    Berawal dari usaha keluarga di Bandar Lampung, Toko Oleh-Oleh Azka Jaya hadir untuk menjembatani hasil bumi terbaik Lampung dengan para pelancong dan keluarga di seluruh Indonesia.
                </p>
                <p style="font-size: 0.96rem; color: var(--aj-muted); margin-bottom: 20px;">
                    Setiap bungkus keripik pisang kepok, kopi robusta petik merah, hingga tenun tapis dikurasi dengan penuh ketelitian agar kualitas dan cita rasanya selalu terjaga.
                </p>

                <div class="aj-about-features">
                    <div class="aj-about-feature-box">
                        <strong style="color: var(--aj-brown); display: block; margin-bottom: 4px;">Mitra Petani &amp; UMKM</strong>
                        <span style="font-size: 0.84rem; color: var(--aj-muted);">Memberdayakan kebun lokal dan pengrajin tradisional Lampung.</span>
                    </div>
                    <div class="aj-about-feature-box">
                        <strong style="color: var(--aj-brown); display: block; margin-bottom: 4px;">Produksi Segar Berkala</strong>
                        <span style="font-size: 0.84rem; color: var(--aj-muted);">Diolah rutin dalam batch terukur agar selalu renyah saat dibeli.</span>
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <a href="{{ route('about') }}" class="aj-btn aj-btn-outline">Baca Kisah Selengkapnya &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Promosi & Ajakan Melihat Katalog --}}
    <section class="aj-promo-banner">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container aj-promo-grid aj-reveal">
            <div>
                <span class="aj-pill-badge" style="background-color: var(--aj-yellow); margin-bottom: 16px;">
                    Buah Tangan Spesial Lampung
                </span>
                <h2 class="aj-promo-title">Jangan Pulang dari Lampung Tanpa Membawa Rasanya.</h2>
                <p class="aj-promo-desc">
                    Cek ketersediaan stok keripik pisang cokelat lumer, kopi robusta Liwa, sambal tempoyak, hingga cinderamata tapis secara langsung di katalog digital kami sebelum berkunjung ke toko.
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-yellow">Buka Katalog Lengkap &rarr;</a>
                    <a href="{{ route('contact') }}" class="aj-btn aj-btn-outline" style="background: transparent; border-color: var(--aj-yellow-soft); color: var(--aj-warm-white);">
                        Hubungi Toko
                    </a>
                </div>
            </div>

            <div>
                <img src="{{ asset('images/cat-cinderamata.jpg') }}" alt="Paket Oleh-Oleh Khas Lampung Azka Jaya" class="aj-promo-img">
            </div>
        </div>
    </section>
@endsection

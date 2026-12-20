@extends('layouts.public')

@section('title', 'Katalog Produk — Azka Jaya')

@section('content')
    {{-- Banner Judul Katalog --}}
    <section class="aj-page-banner">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tr'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container" style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 24px;">
            <div class="aj-reveal is-visible">
                <span class="aj-pill-badge" style="margin-bottom: 12px;">
                    @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 18])
                    Koleksi Oleh-Oleh Khas Lampung
                </span>
                <h1 class="aj-section-title" style="font-size: clamp(2rem, 3.6vw, 2.75rem); margin: 0;">Katalog Produk</h1>
            </div>
            <p style="max-width: 440px; font-size: 0.95rem; color: var(--aj-muted); margin: 0;" class="aj-reveal is-visible">
                Temukan keripik pisang kepok renyah, kopi robusta petik merah Liwa, sambal tempoyak, hingga cinderamata tapis dengan stok terpantau langsung.
            </p>
        </div>
    </section>

    <div class="aj-wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path d="M0,32 C320,64 680,4 1040,36 C1240,54 1360,24 1440,30 L1440,60 L0,60 Z" fill="#FFF8E9"/>
        </svg>
    </div>

    {{-- Konten Katalog dengan Background Dekoratif --}}
    <section class="aj-catalog-bg">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-bl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container aj-catalog-layout">
            {{-- Sidebar Pencarian & Filter --}}
            <aside class="aj-filter-panel aj-reveal is-visible">
                <form method="GET" action="{{ route('catalog.index') }}" id="catalogFilterForm">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="aj-filter-group">
                        <label for="search" class="aj-filter-label">Cari Produk</label>
                        <div style="display: flex; gap: 8px;">
                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Keripik, kopi, sambal..."
                                class="aj-input"
                            >
                            <button type="submit" class="aj-btn aj-btn-primary aj-btn-sm" aria-label="Cari">Cari</button>
                        </div>
                    </div>

                    <div class="aj-filter-group">
                        <span class="aj-filter-label">Kategori Produk</span>
                        <div class="aj-cat-list">
                            <a
                                href="{{ route('catalog.index', array_filter(['search' => request('search'), 'price_range' => request('price_range')])) }}"
                                class="aj-cat-item {{ !request('category') ? 'active' : '' }}"
                            >
                                <span>Semua Kategori</span>
                                <span>&rarr;</span>
                            </a>
                            @foreach($categories as $cat)
                                <a
                                    href="{{ route('catalog.index', array_filter(['category' => $cat->slug, 'search' => request('search'), 'price_range' => request('price_range')])) }}"
                                    class="aj-cat-item {{ request('category') === $cat->slug ? 'active' : '' }}"
                                >
                                    <span>{{ $cat->name }}</span>
                                    <span>&rsaquo;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="aj-filter-group">
                        <span class="aj-filter-label">Kisaran Harga</span>
                        <div class="aj-radio-list">
                            @php
                                $ranges = [
                                    'all' => 'Semua Harga',
                                    'under_25' => 'Di bawah Rp 25.000',
                                    '25_50' => 'Rp 25.000 - Rp 50.000',
                                    'above_50' => 'Di atas Rp 50.000',
                                ];
                            @endphp
                            @foreach($ranges as $val => $label)
                                <label class="aj-radio-item">
                                    <input
                                        type="radio"
                                        name="price_range"
                                        value="{{ $val }}"
                                        {{ $priceRange === $val ? 'checked' : '' }}
                                        onchange="document.getElementById('catalogFilterForm').submit()"
                                    >
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if(request()->hasAny(['search', 'category', 'price_range']))
                        <div style="padding-top: 8px;">
                            <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-yellow aj-btn-sm aj-btn-block">
                                Reset Semua Filter
                            </a>
                        </div>
                    @endif
                </form>
            </aside>

            {{-- Grid Produk --}}
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; padding: 12px 18px; background: var(--aj-warm-white); border: 1px solid var(--aj-border); border-radius: 14px;">
                    <span style="font-size: 0.88rem; color: var(--aj-muted);">
                        Menampilkan <strong style="color: var(--aj-brown);">{{ $products->count() }}</strong> dari <strong style="color: var(--aj-brown);">{{ $products->total() }}</strong> produk tersedia
                    </span>
                    <span class="aj-pill-badge" style="padding: 4px 12px; font-size: 0.74rem;">
                        Stok Diperbarui Real-Time
                    </span>
                </div>

                @if($products->isEmpty())
                    <div class="aj-detail-card" style="text-align: center; padding: 56px 24px;">
                        <div style="margin-bottom: 12px;">
                            @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 42])
                        </div>
                        <h3 style="margin: 0 0 8px;">Produk Tidak Ditemukan</h3>
                        <p style="color: var(--aj-muted); margin: 0 0 22px;">Coba ubah kata kunci pencarian atau pilih kategori oleh-oleh lainnya.</p>
                        <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-primary aj-btn-sm">Lihat Semua Produk</a>
                    </div>
                @else
                    <div class="aj-product-grid-3 aj-reveal is-visible">
                        @foreach($products as $product)
                            @include('public.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="aj-pagination">
                            {{ $products->links('components.pagination') }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection

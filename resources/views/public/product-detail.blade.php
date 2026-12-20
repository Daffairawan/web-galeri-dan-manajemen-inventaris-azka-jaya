@extends('layouts.public')

@section('title', $product->name . ' — Azka Jaya')

@section('content')
    <section class="aj-catalog-bg" style="padding-bottom: 64px;">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container">
            <div class="aj-detail-bar">
                <a href="{{ route('catalog.index') }}" class="aj-btn aj-btn-light-outline aj-btn-sm">
                    &larr; Kembali ke Katalog
                </a>
                <span class="aj-pill-badge">SKU: {{ $product->code }}</span>
            </div>

            <div class="aj-detail-grid aj-reveal is-visible">
                <div>
                    <img
                        id="mainProductImage"
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="aj-detail-main-img"
                    >

                    @if(!empty($product->gallery) && is_array($product->gallery))
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 14px;">
                            <button type="button" onclick="document.getElementById('mainProductImage').src='{{ $product->image_url }}'" style="padding: 0; border: 2px solid var(--aj-brown); border-radius: 10px; overflow: hidden; cursor: pointer; background: none;">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover;">
                            </button>
                            @foreach($product->gallery as $imgPath)
                                <button type="button" onclick="document.getElementById('mainProductImage').src='{{ asset('storage/' . $imgPath) }}'" style="padding: 0; border: 1px solid var(--aj-border); border-radius: 10px; overflow: hidden; cursor: pointer; background: none;">
                                    <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $product->name }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover;">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="aj-detail-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px;">
                        <span class="aj-eyebrow" style="margin: 0;">{{ $product->category->name ?? 'Oleh-Oleh Lampung' }}</span>
                        @if($product->stock <= 0)
                            <span class="aj-stock-badge aj-stock-habis">Stok Sedang Habis</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="aj-stock-badge aj-stock-menipis">Stok Menipis: {{ $product->stock }}</span>
                        @else
                            <span class="aj-stock-badge aj-stock-tersedia">Stok Tersedia: {{ $product->stock }}</span>
                        @endif
                    </div>

                    <h1 style="font-size: 1.95rem; line-height: 1.18; margin: 0 0 12px;">{{ $product->name }}</h1>
                    <div style="display: flex; align-items: baseline; gap: 8px; padding-bottom: 18px; border-bottom: 1px dashed var(--aj-border); margin-bottom: 18px;">
                        <span style="font-size: 1.65rem; font-weight: 700; color: var(--aj-brown);">{{ $product->formatted_price }}</span>
                        @if($product->weight)
                            <span style="font-size: 0.86rem; color: var(--aj-muted);">/ Kemasan {{ $product->weight }}</span>
                        @endif
                    </div>

                    <div style="margin-bottom: 20px;">
                        <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.88rem; font-weight: 700; color: var(--aj-brown); margin: 0 0 8px;">Deskripsi Produk</h2>
                        <p style="font-size: 0.94rem; color: var(--aj-muted); margin: 0;">
                            {{ $product->description ?: 'Produk oleh-oleh khas Lampung berkualitas pilihan dari Toko Azka Jaya.' }}
                        </p>
                    </div>

                    @if(count($product->variants_list) > 0)
                        <div style="margin-bottom: 22px; padding-top: 16px; border-top: 1px dashed var(--aj-border);">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                <span style="font-size: 0.85rem; font-weight: 700; color: var(--aj-brown);">Varian Rasa / Pilihan</span>
                                <span style="font-size: 0.78rem; color: var(--aj-muted);">{{ count($product->variants_list) }} pilihan tersedia</span>
                            </div>
                            <div class="aj-variant-list">
                                @foreach($product->variants_list as $index => $variant)
                                    <button
                                        type="button"
                                        class="aj-variant-pill {{ $index === 0 ? 'active' : '' }}"
                                        onclick="document.querySelectorAll('.aj-variant-pill').forEach(el => el.classList.remove('active')); this.classList.add('active');"
                                    >
                                        {{ $variant }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; padding: 14px 0; border-top: 1px dashed var(--aj-border); border-bottom: 1px dashed var(--aj-border); margin-bottom: 22px;">
                        <div style="background: var(--aj-cream); padding: 12px; border-radius: 12px;">
                            <span style="display: block; font-size: 0.75rem; color: var(--aj-muted);">Berat Bersih</span>
                            <strong style="font-size: 0.92rem; color: var(--aj-brown);">{{ $product->weight ?? '-' }}</strong>
                        </div>
                        <div style="background: var(--aj-cream); padding: 12px; border-radius: 12px;">
                            <span style="display: block; font-size: 0.75rem; color: var(--aj-muted);">Daya Tahan</span>
                            <strong style="font-size: 0.92rem; color: var(--aj-brown);">{{ $product->shelf_life ?? '-' }}</strong>
                        </div>
                    </div>

                    @php
                        $waNumber = preg_replace('/[^0-9]/', '', $storeSettings['whatsapp'] ?? '');
                        $waText = urlencode("Halo Toko Azka Jaya, saya ingin menanyakan ketersediaan produk: {$product->name} ({$product->code}).");
                    @endphp
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @if($waNumber)
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" class="aj-btn aj-btn-yellow aj-btn-block">
                                Tanya / Pesan via WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('contact') }}" class="aj-btn aj-btn-outline aj-btn-block">
                            Lihat Lokasi Toko Azka Jaya
                        </a>
                    </div>
                </div>
            </div>

            @if($relatedProducts->isNotEmpty())
                <div class="aj-reveal">
                    <h2 class="aj-section-title" style="font-size: 1.65rem; margin-bottom: 20px;">Produk Serupa Lainnya</h2>
                    <div class="aj-product-grid-3">
                        @foreach($relatedProducts as $related)
                            @include('public.partials.product-card', ['product' => $related])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

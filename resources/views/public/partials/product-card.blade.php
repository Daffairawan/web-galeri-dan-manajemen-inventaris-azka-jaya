<article class="aj-product-card">
    <a href="{{ route('catalog.show', $product->slug) }}" class="aj-product-media">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="aj-product-img" loading="lazy">
        <div class="aj-product-stock-float">
            @include('public.partials.stock-badge', ['product' => $product])
        </div>
    </a>
    <div class="aj-product-body">
        <div class="aj-product-cat">{{ $product->category->name ?? 'Oleh-Oleh' }}</div>
        <h3 class="aj-product-title">
            <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>
        <div class="aj-product-footer">
            <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 8px;">
                <span class="aj-product-price">{{ $product->formatted_price }}</span>
                @if($product->weight)
                    <span style="font-size: 0.76rem; color: var(--aj-muted);">{{ $product->weight }}</span>
                @endif
            </div>
            <a href="{{ route('catalog.show', $product->slug) }}" class="aj-btn aj-btn-light-outline aj-btn-sm aj-btn-block">
                Lihat Detail &rarr;
            </a>
        </div>
    </div>
</article>

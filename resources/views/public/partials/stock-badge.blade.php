@if($product->stock <= 0)
    <span class="aj-stock-badge aj-stock-habis">Habis</span>
@elseif($product->stock <= $product->min_stock)
    <span class="aj-stock-badge aj-stock-menipis">Menipis: {{ $product->stock }}</span>
@else
    <span class="aj-stock-badge aj-stock-tersedia">Stok: {{ $product->stock }}</span>
@endif

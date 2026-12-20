<div class="aj-form-grid-2" style="margin-bottom: 16px;">
    <div>
        <label for="code" class="aj-label">Kode Produk (SKU) *</label>
        <input type="text" id="code" name="code" value="{{ old('code', $product->code ?? '') }}" class="aj-input" placeholder="Contoh: KP-CKL-001" required>
    </div>

    <div>
        <label for="category_id" class="aj-label">Kategori *</label>
        <select id="category_id" name="category_id" class="aj-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div style="margin-bottom: 16px;">
    <label for="name" class="aj-label">Nama Produk *</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" class="aj-input" placeholder="Contoh: Keripik Pisang Kepok Cokelat Lumer" required>
</div>

<div class="aj-form-grid-2" style="margin-bottom: 16px;">
    <div>
        <label for="price" class="aj-label">Harga (Rp) *</label>
        <input type="number" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" class="aj-input" min="0" required>
    </div>

    @if(isset($product))
        <div>
            <label class="aj-label">Stok Saat Ini</label>
            <input type="text" value="{{ $product->stock }} unit (ubah lewat Barang Masuk / Keluar)" class="aj-input" disabled>
        </div>
    @else
        <div>
            <label for="stock" class="aj-label">Stok Awal *</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" class="aj-input" min="0" required>
        </div>
    @endif
</div>

<div class="aj-form-grid-2" style="margin-bottom: 16px;">
    <div>
        <label for="min_stock" class="aj-label">Batas Stok Menipis *</label>
        <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 10) }}" class="aj-input" min="0" required>
    </div>

    <div>
        <label for="variant" class="aj-label">Varian Rasa / Pilihan (pisahkan dengan koma)</label>
        <input type="text" id="variant" name="variant" value="{{ old('variant', $product->variant ?? '') }}" class="aj-input" placeholder="Cokelat Lumer, Keju Susu, Matcha">
    </div>
</div>

<div class="aj-form-grid-2" style="margin-bottom: 16px;">
    <div>
        <label for="weight" class="aj-label">Berat Bersih</label>
        <input type="text" id="weight" name="weight" value="{{ old('weight', $product->weight ?? '') }}" class="aj-input" placeholder="Contoh: 200 gram">
    </div>

    <div>
        <label for="shelf_life" class="aj-label">Daya Tahan</label>
        <input type="text" id="shelf_life" name="shelf_life" value="{{ old('shelf_life', $product->shelf_life ?? '') }}" class="aj-input" placeholder="Contoh: 3 Bulan (Kemasan Segel)">
    </div>
</div>

<div style="margin-bottom: 16px;">
    <label for="description" class="aj-label">Deskripsi Produk</label>
    <textarea id="description" name="description" rows="4" class="aj-textarea" placeholder="Jelaskan keunggulan dan cita rasa produk...">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div style="margin-bottom: 16px;">
    <label for="image" class="aj-label">Foto Produk (JPG/PNG/WEBP, maks. 2MB)</label>
    <input type="file" id="image" name="image" class="aj-input" accept="image/*">
    @if(isset($product) && $product->image)
        <div style="margin-top: 10px;">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 110px; height: 84px; object-fit: cover; border-radius: 6px; border: 1px solid var(--aj-border);">
        </div>
    @endif
</div>

<div style="display: flex; gap: 24px; margin-bottom: 22px; flex-wrap: wrap;">
    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.88rem; cursor: pointer;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} style="accent-color: var(--aj-brown);">
        <span>Tampilkan di Katalog Publik (Aktif)</span>
    </label>

    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.88rem; cursor: pointer;">
        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} style="accent-color: var(--aj-brown);">
        <span>Jadikan Produk Pilihan Minggu Ini</span>
    </label>
</div>

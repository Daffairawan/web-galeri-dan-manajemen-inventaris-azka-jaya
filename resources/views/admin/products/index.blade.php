@extends('layouts.admin')

@section('title', 'Manajemen Produk')
@section('page_title', 'Manajemen Inventaris')
@section('page_subtitle', 'Kelola data produk, barang masuk, barang keluar, dan riwayat stok.')

@section('header_actions')
    <a href="{{ route('admin.stock-in.index') }}" class="aj-btn aj-btn-outline aj-btn-sm">+ Catat Barang Masuk</a>
    <a href="{{ route('admin.products.create') }}" class="aj-btn aj-btn-primary aj-btn-sm">+ Tambah Produk</a>
@endsection

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('admin.products.index') }}" class="aj-btn aj-btn-primary aj-btn-sm">Data Produk</a>
            <a href="{{ route('admin.history.index') }}" class="aj-btn aj-btn-outline aj-btn-sm">Riwayat Perubahan Stok</a>
        </div>

        <form method="GET" action="{{ route('admin.products.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <select name="category_id" class="aj-select" style="width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama produk..."
                class="aj-input"
                style="width: 240px;"
            >
            <button type="submit" class="aj-btn aj-btn-primary aj-btn-sm">Cari</button>
        </form>
    </div>

    <div class="aj-card" style="padding: 0; overflow: hidden;">
        <div class="aj-table-wrap">
            <table class="aj-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td style="font-family: monospace; font-size: 0.82rem; color: var(--aj-muted);">
                                {{ $product->code }}
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 42px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--aj-border);">
                                    <div>
                                        <div style="font-weight: 600;">{{ $product->name }}</div>
                                        @if(!$product->is_active)
                                            <span style="font-size: 0.72rem; color: var(--aj-danger-text);">Nonaktif di Katalog</span>
                                        @elseif($product->is_featured)
                                            <span style="font-size: 0.72rem; color: var(--aj-coffee);">Produk Pilihan</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td style="font-weight: 600;">{{ $product->formatted_price }}</td>
                            <td style="font-weight: 700;">{{ $product->stock }}</td>
                            <td>
                                @if($product->stock <= 0)
                                    <span class="aj-badge aj-badge-danger">Habis</span>
                                @elseif($product->stock <= $product->min_stock)
                                    <span class="aj-badge aj-badge-warn">Menipis</span>
                                @else
                                    <span class="aj-badge aj-badge-success">Tersedia</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.products.edit', $product) }}" class="aj-btn aj-btn-outline aj-btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('Hapus produk {{ $product->name }}? Riwayat transaksi tetap akan tersimpan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="aj-btn aj-btn-danger aj-btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 32px; color: var(--aj-muted);">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 14px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <span style="font-size: 0.84rem; color: var(--aj-muted);">
            Menampilkan <strong>{{ $products->count() }}</strong> dari <strong>{{ $products->total() }}</strong> produk
        </span>
        @if($products->hasPages())
            <div>
                {{ $products->links('components.pagination') }}
            </div>
        @endif
    </div>
@endsection

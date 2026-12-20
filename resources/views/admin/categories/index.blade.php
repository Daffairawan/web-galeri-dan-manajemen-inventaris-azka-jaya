@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('page_title', 'Kategori Produk')
@section('page_subtitle', 'Kelola pengelompokan kategori oleh-oleh khas Lampung.')

@section('header_actions')
    <a href="{{ route('admin.categories.create') }}" class="aj-btn aj-btn-primary aj-btn-sm">+ Tambah Kategori</a>
@endsection

@section('content')
    <div class="aj-card" style="padding: 0; overflow: hidden;">
        <div class="aj-table-wrap">
            <table class="aj-table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td style="font-weight: 600;">{{ $category->name }}</td>
                            <td style="font-family: monospace; font-size: 0.82rem; color: var(--aj-muted);">{{ $category->slug }}</td>
                            <td style="color: var(--aj-muted); max-width: 340px;">{{ Str::limit($category->description, 80) }}</td>
                            <td><span class="aj-badge aj-badge-brown">{{ $category->products_count }} produk</span></td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="aj-btn aj-btn-outline aj-btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display: inline;" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="aj-btn aj-btn-danger aj-btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 32px; color: var(--aj-muted);">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori: ' . $category->name)
@section('page_subtitle', 'Perbarui informasi kategori produk.')

@section('header_actions')
    <a href="{{ route('admin.categories.index') }}" class="aj-btn aj-btn-outline aj-btn-sm">&larr; Kembali</a>
@endsection

@section('content')
    <div class="aj-card" style="max-width: 620px;">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 16px;">
                <label for="name" class="aj-label">Nama Kategori *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="aj-input" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="description" class="aj-label">Deskripsi Singkat</label>
                <textarea id="description" name="description" rows="3" class="aj-textarea">{{ old('description', $category->description) }}</textarea>
            </div>

            <div style="margin-bottom: 22px;">
                <label for="image" class="aj-label">Foto Kategori (Opsional, maks. 2MB)</label>
                <input type="file" id="image" name="image" class="aj-input" accept="image/*">
                @if($category->image)
                    <div style="margin-top: 10px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" style="width: 110px; height: 74px; object-fit: cover; border-radius: 6px; border: 1px solid var(--aj-border);">
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.84rem; color: var(--aj-muted); cursor: pointer;">
                            <input type="checkbox" name="reset_image" value="1" style="accent-color: var(--aj-brown);">
                            <span>Gunakan gambar bawaan kategori</span>
                        </label>
                    </div>
                @endif
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="aj-btn aj-btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.categories.index') }}" class="aj-btn aj-btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

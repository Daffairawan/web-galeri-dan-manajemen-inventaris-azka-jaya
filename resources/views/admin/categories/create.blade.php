@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Baru')
@section('page_subtitle', 'Buat kategori produk baru untuk katalog Azka Jaya.')

@section('header_actions')
    <a href="{{ route('admin.categories.index') }}" class="aj-btn aj-btn-outline aj-btn-sm">&larr; Kembali</a>
@endsection

@section('content')
    <div class="aj-card" style="max-width: 620px;">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 16px;">
                <label for="name" class="aj-label">Nama Kategori *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="aj-input" placeholder="Contoh: Keripik Pisang" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="description" class="aj-label">Deskripsi Singkat</label>
                <textarea id="description" name="description" rows="3" class="aj-textarea" placeholder="Penjelasan singkat kategori...">{{ old('description') }}</textarea>
            </div>

            <div style="margin-bottom: 22px;">
                <label for="image" class="aj-label">Foto Kategori (Opsional, maks. 2MB)</label>
                <input type="file" id="image" name="image" class="aj-input" accept="image/*">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="aj-btn aj-btn-primary">Simpan Kategori</button>
                <a href="{{ route('admin.categories.index') }}" class="aj-btn aj-btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

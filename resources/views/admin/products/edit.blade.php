@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk: ' . $product->name)
@section('page_subtitle', 'Perbarui informasi produk pada katalog dan inventaris.')

@section('header_actions')
    <a href="{{ route('admin.products.index') }}" class="aj-btn aj-btn-outline aj-btn-sm">&larr; Kembali</a>
@endsection

@section('content')
    <div class="aj-card" style="max-width: 820px;">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.products._form', ['product' => $product])
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="aj-btn aj-btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.products.index') }}" class="aj-btn aj-btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

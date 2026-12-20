@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk Baru')
@section('page_subtitle', 'Tambahkan oleh-oleh baru ke inventaris dan katalog Azka Jaya.')

@section('header_actions')
    <a href="{{ route('admin.products.index') }}" class="aj-btn aj-btn-outline aj-btn-sm">&larr; Kembali</a>
@endsection

@section('content')
    <div class="aj-card" style="max-width: 820px;">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form')
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="aj-btn aj-btn-primary">Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="aj-btn aj-btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection

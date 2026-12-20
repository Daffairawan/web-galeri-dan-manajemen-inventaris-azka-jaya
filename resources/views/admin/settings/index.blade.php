@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('page_title', 'Pengaturan Toko')
@section('page_subtitle', 'Kelola informasi alamat, kontak WhatsApp, jam buka, dan deskripsi toko publik.')

@section('content')
    <div class="aj-card" style="max-width: 820px;">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px; padding: 14px 16px; background: var(--aj-cream); border: 1px solid var(--aj-border); border-radius: 8px; display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                @if(!empty($settings['store_logo']))
                    <img src="{{ asset('storage/' . $settings['store_logo']) }}" alt="Logo Toko" style="width: 56px; height: 56px; object-fit: contain; border-radius: 8px; background: #fff; padding: 4px; border: 1px solid var(--aj-border);">
                @endif
                <div style="flex: 1; min-width: 220px;">
                    <label for="store_logo" class="aj-label">Logo Toko &amp; Favicon Tab Browser (PNG/JPG/WEBP/SVG, maks. 2MB)</label>
                    <input type="file" id="store_logo" name="store_logo" class="aj-input" accept="image/*">
                </div>
            </div>

            <div class="aj-form-grid-2" style="margin-bottom: 16px;">
                <div>
                    <label for="store_name" class="aj-label">Nama Toko *</label>
                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? 'Azka Jaya') }}" class="aj-input" required>
                </div>
                <div>
                    <label for="store_tagline" class="aj-label">Tagline *</label>
                    <input type="text" id="store_tagline" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline'] ?? '') }}" class="aj-input" required>
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="store_description" class="aj-label">Deskripsi Singkat Toko *</label>
                <textarea id="store_description" name="store_description" rows="3" class="aj-textarea" required>{{ old('store_description', $settings['store_description'] ?? '') }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="address" class="aj-label">Alamat Lengkap *</label>
                <textarea id="address" name="address" rows="2" class="aj-textarea" required>{{ old('address', $settings['address'] ?? '') }}</textarea>
            </div>

            <div class="aj-form-grid-2" style="margin-bottom: 16px;">
                <div>
                    <label for="whatsapp" class="aj-label">Nomor WhatsApp *</label>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" class="aj-input" required>
                </div>
                <div>
                    <label for="email" class="aj-label">Email Toko *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="aj-input" required>
                </div>
            </div>

            <div class="aj-form-grid-2" style="margin-bottom: 16px;">
                <div>
                    <label for="opening_hours" class="aj-label">Jam Operasional *</label>
                    <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $settings['opening_hours'] ?? '') }}" class="aj-input" required>
                </div>
                <div>
                    <label for="maps_note" class="aj-label">Catatan Lokasi</label>
                    <input type="text" id="maps_note" name="maps_note" value="{{ old('maps_note', $settings['maps_note'] ?? '') }}" class="aj-input">
                </div>
            </div>

            <div class="aj-form-grid-2" style="margin-bottom: 22px;">
                <div>
                    <label for="instagram" class="aj-label">Instagram</label>
                    <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $settings['instagram'] ?? '') }}" class="aj-input">
                </div>
                <div>
                    <label for="tiktok" class="aj-label">TikTok</label>
                    <input type="text" id="tiktok" name="tiktok" value="{{ old('tiktok', $settings['tiktok'] ?? '') }}" class="aj-input">
                </div>
            </div>

            <button type="submit" class="aj-btn aj-btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
@endsection

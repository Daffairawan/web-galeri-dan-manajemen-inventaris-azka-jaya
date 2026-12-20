@extends('layouts.public')

@section('title', 'Kontak — Azka Jaya')

@section('content')
    {{-- Banner Kontak --}}
    <section class="aj-page-banner">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-tr'])

        <div class="aj-container" style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 24px;">
            <div class="aj-reveal is-visible">
                <span class="aj-pill-badge" style="margin-bottom: 12px;">
                    @include('public.partials.tropical-ornaments', ['variant' => 'banana-icon', 'size' => 18])
                    Hubungi Kami
                </span>
                <h1 class="aj-section-title" style="font-size: clamp(2rem, 3.6vw, 2.75rem); margin: 0;">Lokasi &amp; Informasi Kontak</h1>
            </div>
            <p style="max-width: 440px; font-size: 0.95rem; color: var(--aj-muted); margin: 0;" class="aj-reveal is-visible">
                Kunjungi gerai Toko Oleh-Oleh Azka Jaya di Bandar Lampung atau hubungi tim kami melalui WhatsApp untuk menanyakan ketersediaan produk.
            </p>
        </div>
    </section>

    <div class="aj-wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path d="M0,32 C320,64 680,4 1040,36 C1240,54 1360,24 1440,30 L1440,60 L0,60 Z" fill="#FFF8E9"/>
        </svg>
    </div>

    <section class="aj-catalog-bg" style="padding: 40px 0 76px;">
        @include('public.partials.tropical-ornaments', ['variant' => 'leaf-bl'])
        @include('public.partials.tropical-ornaments', ['variant' => 'cocoa-br'])

        <div class="aj-container aj-contact-grid">
            {{-- Kolom Kiri: Informasi Toko --}}
            <div style="display: flex; flex-direction: column; gap: 20px;" class="aj-reveal is-visible">
                <div class="aj-detail-card">
                    <span class="aj-eyebrow">Alamat Toko</span>
                    <h2 style="font-size: 1.35rem; margin: 0 0 10px;">Gerai Azka Jaya Bandar Lampung</h2>
                    <p style="color: var(--aj-charcoal); margin: 0 0 8px; font-weight: 600;">
                        {{ $storeSettings['address'] ?? 'Jl. Raden Intan No. 45, Enggal, Kota Bandar Lampung, Lampung 35118' }}
                    </p>
                    <p style="color: var(--aj-muted); font-size: 0.88rem; margin: 0;">
                        {{ $storeSettings['maps_note'] ?? 'Pusat Kota Bandar Lampung' }}
                    </p>
                </div>

                <div class="aj-detail-card">
                    <span class="aj-eyebrow">Layanan Pelanggan</span>
                    <h2 style="font-size: 1.35rem; margin: 0 0 12px;">Kontak &amp; Jam Operasional</h2>
                    <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 18px;">
                        <p style="margin: 0;"><strong>WhatsApp:</strong> {{ $storeSettings['whatsapp'] ?? '+62 812-7890-4455' }}</p>
                        <p style="margin: 0;"><strong>Email:</strong> {{ $storeSettings['email'] ?? 'halo@azkajaya.id' }}</p>
                        <p style="margin: 0;"><strong>Jam Buka:</strong> {{ $storeSettings['opening_hours'] ?? 'Setiap Hari, 08.00 - 21.00 WIB' }}</p>
                        @if(!empty($storeSettings['instagram']))
                            <p style="margin: 0;"><strong>Instagram:</strong> {{ $storeSettings['instagram'] }}</p>
                        @endif
                        @if(!empty($storeSettings['tiktok']))
                            <p style="margin: 0;"><strong>TikTok:</strong> {{ $storeSettings['tiktok'] }}</p>
                        @endif
                    </div>

                    @php
                        $waNumber = preg_replace('/[^0-9]/', '', $storeSettings['whatsapp'] ?? '');
                    @endphp
                    @if($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="aj-btn aj-btn-yellow aj-btn-block">
                            Chat via WhatsApp Sekarang
                        </a>
                    @endif
                </div>
            </div>

            {{-- Kolom Kanan: Form Kirim Pesan ke WhatsApp & Peta Lokasi --}}
            <div style="display: flex; flex-direction: column; gap: 20px;" class="aj-reveal is-visible">
                <div class="aj-detail-card">
                    <span class="aj-eyebrow">Kirim Pertanyaan</span>
                    <h2 style="font-size: 1.35rem; margin: 0 0 8px;">Formulir Pesan Cepat</h2>
                    <p style="font-size: 0.88rem; color: var(--aj-muted); margin: 0 0 18px;">
                        Isi formulir berikut untuk mengirim pesan langsung ke WhatsApp resmi Toko Azka Jaya.
                    </p>

                    <form id="contactWaForm" onsubmit="sendToWhatsApp(event)">
                        <div style="margin-bottom: 14px;">
                            <label for="senderName" class="aj-filter-label" style="margin-bottom: 6px;">Nama Anda</label>
                            <input type="text" id="senderName" class="aj-input" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div style="margin-bottom: 14px;">
                            <label for="senderTopic" class="aj-filter-label" style="margin-bottom: 6px;">Keperluan</label>
                            <input type="text" id="senderTopic" class="aj-input" placeholder="Contoh: Cek stok paket oleh-oleh / pemesanan" required>
                        </div>

                        <div style="margin-bottom: 18px;">
                            <label for="senderMessage" class="aj-filter-label" style="margin-bottom: 6px;">Pesan</label>
                            <textarea id="senderMessage" rows="4" class="aj-textarea" placeholder="Tulis pertanyaan atau daftar oleh-oleh yang Anda cari..." required></textarea>
                        </div>

                        <button type="submit" class="aj-btn aj-btn-primary aj-btn-block">
                            Kirim Pesan ke WhatsApp &rarr;
                        </button>
                    </form>
                </div>

                <div class="aj-detail-card" style="background: linear-gradient(135deg, var(--aj-yellow-pale) 0%, var(--aj-warm-white) 100%);">
                    <span class="aj-eyebrow">Peta Lokasi</span>
                    <h3 style="font-size: 1.15rem; margin: 0 0 6px;">{{ $storeSettings['store_name'] ?? 'Azka Jaya' }} — Bandar Lampung</h3>
                    <p style="font-size: 0.86rem; color: var(--aj-muted); margin: 0 0 14px;">
                        {{ $storeSettings['address'] ?? 'Jl. Raden Intan No. 45, Bandar Lampung' }}
                    </p>
                    <a
                        href="https://maps.google.com/?q={{ urlencode($storeSettings['address'] ?? 'Bandar Lampung') }}"
                        target="_blank"
                        rel="noopener"
                        class="aj-btn aj-btn-outline aj-btn-sm"
                    >
                        Buka di Google Maps &nearr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        function sendToWhatsApp(e) {
            e.preventDefault();
            const waNumber = @json($waNumber ?: '6281278904455');
            const name = document.getElementById('senderName').value.trim();
            const topic = document.getElementById('senderTopic').value.trim();
            const message = document.getElementById('senderMessage').value.trim();
            const text = `Halo Toko Azka Jaya,\nNama: ${name}\nPerihal: ${topic}\nPesan: ${message}`;
            window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
        }
    </script>
@endsection

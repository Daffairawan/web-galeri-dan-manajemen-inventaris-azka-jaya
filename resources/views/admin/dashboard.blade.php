@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan inventaris Toko Oleh-Oleh Azka Jaya')

@section('header_actions')
    <a href="{{ route('admin.products.index') }}" class="aj-btn aj-btn-primary aj-btn-sm">+ Kelola Inventaris</a>
@endsection

@section('content')
    {{-- KPI Cards --}}
    <div class="aj-kpi-grid">
        <div class="aj-kpi-card">
            <div class="aj-kpi-label">Total Produk</div>
            <div class="aj-kpi-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">Terdaftar di inventaris</div>
        </div>

        <div class="aj-kpi-card">
            <div class="aj-kpi-label">Total Kategori</div>
            <div class="aj-kpi-value">{{ number_format($totalCategories, 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">Keripik, kopi, sambal, dll.</div>
        </div>

        <div class="aj-kpi-card">
            <div class="aj-kpi-label">Total Stok Tersedia</div>
            <div class="aj-kpi-value">{{ number_format($totalStock, 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">Unit siap jual di toko</div>
        </div>

        <div class="aj-kpi-card warn">
            <div class="aj-kpi-label">Stok Menipis</div>
            <div class="aj-kpi-value">{{ number_format($lowStockCount, 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">Perlu segera restok</div>
        </div>
    </div>

    {{-- Chart: Barang Masuk & Keluar --}}
    <div class="aj-card" style="margin-bottom: 22px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 10px;">
            <div>
                <h2 style="font-size: 1.15rem; margin: 0;">Grafik Barang Masuk &amp; Keluar</h2>
                <p style="font-size: 0.8rem; color: var(--aj-muted); margin: 2px 0 0;">Pergerakan unit dalam 7 hari terakhir</p>
            </div>
            <div style="display: flex; align-items: center; gap: 16px; font-size: 0.8rem;">
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 12px; height: 12px; border-radius: 2px; background: var(--aj-brown); display: inline-block;"></span>
                    Barang Masuk
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 12px; height: 12px; border-radius: 2px; background: var(--aj-yellow); display: inline-block;"></span>
                    Barang Keluar
                </span>
            </div>
        </div>

        <div class="aj-chart-bars">
            @foreach($chartDays as $day)
                @php
                    $inHeight = $day['in'] > 0 ? max(8, round(($day['in'] / $maxChartValue) * 150)) : 4;
                    $outHeight = $day['out'] > 0 ? max(8, round(($day['out'] / $maxChartValue) * 150)) : 4;
                @endphp
                <div class="aj-chart-day" title="{{ $day['full_date'] }}: Masuk {{ $day['in'] }}, Keluar {{ $day['out'] }}">
                    <div class="aj-chart-pair">
                        <div class="aj-bar-in" style="height: {{ $inHeight }}px;" title="Masuk: {{ $day['in'] }}"></div>
                        <div class="aj-bar-out" style="height: {{ $outHeight }}px;" title="Keluar: {{ $day['out'] }}"></div>
                    </div>
                    <span class="aj-chart-label">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bottom 2 Columns --}}
    <div class="aj-grid-2">
        {{-- Aktivitas Inventaris Terbaru --}}
        <div class="aj-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h2 style="font-size: 1.1rem; margin: 0;">Aktivitas Inventaris Terbaru</h2>
                <a href="{{ route('admin.history.index') }}" style="font-size: 0.82rem; font-weight: 600; color: var(--aj-coffee);">Lihat Semua Riwayat &rarr;</a>
            </div>
            <div class="aj-table-wrap">
                <table class="aj-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivities as $item)
                            <tr>
                                <td style="white-space: nowrap; color: var(--aj-muted);">
                                    {{ $item->transaction->date->format('d M Y') }}
                                </td>
                                <td style="font-weight: 600;">{{ $item->product->name ?? '-' }}</td>
                                <td>
                                    @if($item->transaction->type === 'in')
                                        <span class="aj-badge aj-badge-success">Masuk</span>
                                    @else
                                        <span class="aj-badge aj-badge-warn">Keluar</span>
                                    @endif
                                </td>
                                <td style="font-weight: 700;">
                                    {{ $item->transaction->type === 'in' ? '+' : '-' }}{{ $item->quantity }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--aj-muted);">Belum ada aktivitas transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Produk Stok Menipis --}}
        <div class="aj-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h2 style="font-size: 1.1rem; margin: 0;">Produk Stok Menipis</h2>
                <a href="{{ route('admin.stock-in.index') }}" class="aj-badge aj-badge-warn">+ Barang Masuk</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @forelse($lowStockProducts as $low)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; border: 1px solid var(--aj-border); border-radius: 6px; background: var(--aj-cream);">
                        <div>
                            <div style="font-weight: 600; font-size: 0.88rem;">{{ $low->name }}</div>
                            <div style="font-size: 0.76rem; color: var(--aj-muted);">{{ $low->category->name ?? '-' }}</div>
                        </div>
                        <span class="aj-badge {{ $low->stock <= 0 ? 'aj-badge-danger' : 'aj-badge-warn' }}">
                            {{ $low->stock }} unit
                        </span>
                    </div>
                @empty
                    <p style="color: var(--aj-muted); font-size: 0.88rem; margin: 0;">Seluruh stok produk dalam kondisi aman.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

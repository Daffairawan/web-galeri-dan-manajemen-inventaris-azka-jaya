@extends('layouts.admin')

@section('title', 'Laporan Inventaris')
@section('page_title', 'Laporan Inventaris')
@section('page_subtitle', 'Rekapitulasi barang masuk, barang keluar, dan posisi stok saat ini.')

@section('header_actions')
    <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'type' => $type]) }}" class="aj-btn aj-btn-outline aj-btn-sm">
        Export Excel (CSV)
    </a>
    <button type="button" onclick="window.print()" class="aj-btn aj-btn-primary aj-btn-sm">
        Cetak Laporan
    </button>
@endsection

@section('content')
    <div class="aj-card aj-no-print" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.reports.index') }}" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 12px; align-items: end;">
            <div>
                <label for="start_date" class="aj-label">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="aj-input" required>
            </div>
            <div>
                <label for="end_date" class="aj-label">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="aj-input" required>
            </div>
            <div>
                <label for="type" class="aj-label">Jenis Laporan</label>
                <select id="type" name="type" class="aj-select">
                    <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Semua (Masuk &amp; Keluar)</option>
                    <option value="in" {{ $type === 'in' ? 'selected' : '' }}>Barang Masuk Saja</option>
                    <option value="out" {{ $type === 'out' ? 'selected' : '' }}>Barang Keluar Saja</option>
                </select>
            </div>
            <button type="submit" class="aj-btn aj-btn-primary">Tampilkan Laporan</button>
        </form>
    </div>

    <div class="aj-kpi-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="aj-kpi-card">
            <div class="aj-kpi-label">Total Barang Masuk (Periode)</div>
            <div class="aj-kpi-value">{{ number_format($totalIn, 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</div>
        </div>
        <div class="aj-kpi-card">
            <div class="aj-kpi-label">Total Barang Keluar (Periode)</div>
            <div class="aj-kpi-value">{{ number_format($totalOut, 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</div>
        </div>
        <div class="aj-kpi-card">
            <div class="aj-kpi-label">Total Stok Saat Ini</div>
            <div class="aj-kpi-value">{{ number_format($products->sum('stock'), 0, ',', '.') }}</div>
            <div class="aj-kpi-sub">Dari {{ $products->count() }} produk aktif</div>
        </div>
    </div>

    <div class="aj-card" style="margin-bottom: 22px; padding: 0; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--aj-border);">
            <h2 style="font-size: 1.1rem; margin: 0;">Laporan Transaksi Inventaris ({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</h2>
        </div>
        <div class="aj-table-wrap">
            <table class="aj-table">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Admin</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $item)
                        <tr>
                            <td style="font-family: monospace; font-size: 0.82rem;">{{ $item->transaction->transaction_number }}</td>
                            <td>{{ $item->transaction->date->format('d M Y') }}</td>
                            <td>
                                @if($item->transaction->type === 'in')
                                    <span class="aj-badge aj-badge-success">Masuk</span>
                                @else
                                    <span class="aj-badge aj-badge-warn">Keluar</span>
                                @endif
                            </td>
                            <td style="font-weight: 600;">{{ $item->product->name ?? '-' }}</td>
                            <td style="font-weight: 700;">{{ $item->quantity }}</td>
                            <td>{{ $item->transaction->user->name ?? '-' }}</td>
                            <td style="color: var(--aj-muted);">{{ $item->transaction->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 28px; color: var(--aj-muted);">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="aj-card" style="padding: 0; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--aj-border);">
            <h2 style="font-size: 1.1rem; margin: 0;">Laporan Stok Produk Saat Ini</h2>
        </div>
        <div class="aj-table-wrap">
            <table class="aj-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok Saat Ini</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td style="font-family: monospace; font-size: 0.82rem;">{{ $product->code }}</td>
                            <td style="font-weight: 600;">{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->formatted_price }}</td>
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

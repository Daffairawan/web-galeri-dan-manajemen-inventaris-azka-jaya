@extends('layouts.admin')

@section('title', 'Riwayat Inventaris')
@section('page_title', 'Riwayat Inventaris')
@section('page_subtitle', 'Catatan lengkap seluruh transaksi barang masuk dan barang keluar.')

@section('content')
    <div class="aj-card" style="margin-bottom: 18px;">
        <form method="GET" action="{{ route('admin.history.index') }}" style="display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr auto; gap: 10px; align-items: end;">
            <div>
                <label for="search" class="aj-label">Cari Transaksi / Produk</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" class="aj-input" placeholder="Nomor transaksi atau nama produk...">
            </div>
            <div>
                <label for="type" class="aj-label">Jenis Transaksi</label>
                <select id="type" name="type" class="aj-select">
                    <option value="">Semua Jenis</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar</option>
                </select>
            </div>
            <div>
                <label for="start_date" class="aj-label">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="aj-input">
            </div>
            <div>
                <label for="end_date" class="aj-label">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="aj-input">
            </div>
            <div style="display: flex; gap: 6px;">
                <button type="submit" class="aj-btn aj-btn-primary">Filter</button>
                <a href="{{ route('admin.history.index') }}" class="aj-btn aj-btn-outline">Reset</a>
            </div>
        </form>
    </div>

    <div class="aj-card" style="padding: 0; overflow: hidden;">
        <div class="aj-table-wrap">
            <table class="aj-table">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nama Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Admin</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $item)
                        <tr>
                            <td style="font-family: monospace; font-size: 0.82rem;">{{ $item->transaction->transaction_number }}</td>
                            <td style="white-space: nowrap;">{{ $item->transaction->date->format('d M Y') }}</td>
                            <td style="font-weight: 600;">
                                {{ $item->product->name ?? '-' }}
                                @if($item->product?->trashed())
                                    <span style="font-size: 0.72rem; color: var(--aj-muted);">(Produk diarsipkan)</span>
                                @endif
                            </td>
                            <td>
                                @if($item->transaction->type === 'in')
                                    <span class="aj-badge aj-badge-success">Barang Masuk</span>
                                @else
                                    <span class="aj-badge aj-badge-warn">Barang Keluar</span>
                                @endif
                            </td>
                            <td style="font-weight: 700;">
                                {{ $item->transaction->type === 'in' ? '+' : '-' }}{{ $item->quantity }}
                            </td>
                            <td>{{ $item->transaction->user->name ?? '-' }}</td>
                            <td style="color: var(--aj-muted); max-width: 240px;">{{ $item->transaction->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 32px; color: var(--aj-muted);">Tidak ada riwayat transaksi yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($histories->hasPages())
        <div style="margin-top: 18px;">
            {{ $histories->links('components.pagination') }}
        </div>
    @endif
@endsection

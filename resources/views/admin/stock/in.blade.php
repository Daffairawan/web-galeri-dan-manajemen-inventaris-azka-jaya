@extends('layouts.admin')

@section('title', 'Barang Masuk')
@section('page_title', 'Barang Masuk')
@section('page_subtitle', 'Catat penambahan stok barang dari produksi atau pemasok.')

@section('content')
    <div class="aj-grid-2">
        <div class="aj-card">
            <h2 style="font-size: 1.15rem; margin: 0 0 16px;">Form Pencatatan Barang Masuk</h2>
            <form method="POST" action="{{ route('admin.stock-in.store') }}" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                @csrf
                <div class="aj-form-grid-2" style="margin-bottom: 16px;">
                    <div>
                        <label for="transaction_number" class="aj-label">Nomor Transaksi *</label>
                        <input type="text" id="transaction_number" name="transaction_number" value="{{ old('transaction_number', $suggestedNumber) }}" class="aj-input" required>
                    </div>
                    <div>
                        <label for="date" class="aj-label">Tanggal *</label>
                        <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}" class="aj-input" required>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="product_id" class="aj-label">Pilih Produk *</label>
                    <select id="product_id" name="product_id" class="aj-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}>
                                [{{ $product->code }}] {{ $product->name }} (Stok saat ini: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="quantity" class="aj-label">Jumlah Barang Masuk *</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" class="aj-input" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="description" class="aj-label">Keterangan</label>
                    <textarea id="description" name="description" rows="3" class="aj-textarea" placeholder="Contoh: Restok dari dapur produksi / pemasok Liwa">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="aj-btn aj-btn-primary">Simpan Barang Masuk</button>
            </form>
        </div>

        <div class="aj-card">
            <h2 style="font-size: 1.1rem; margin: 0 0 14px;">Barang Masuk Terbaru</h2>
            <div class="aj-table-wrap">
                <table class="aj-table">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $trx)
                            @foreach($trx->details as $detail)
                                <tr>
                                    <td>
                                        <div style="font-family: monospace; font-size: 0.78rem;">{{ $trx->transaction_number }}</div>
                                        <div style="font-size: 0.75rem; color: var(--aj-muted);">{{ $trx->date->format('d M Y') }}</div>
                                    </td>
                                    <td style="font-weight: 600;">{{ $detail->product->name ?? '-' }}</td>
                                    <td><span class="aj-badge aj-badge-success">+{{ $detail->quantity }}</span></td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--aj-muted);">Belum ada data barang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

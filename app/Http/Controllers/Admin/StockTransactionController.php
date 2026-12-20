<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockTransactionRequest;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockTransactionDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function indexIn(): View
    {
        $products = Product::query()->with('category')->orderBy('name')->get();
        $suggestedNumber = $this->generateTransactionNumber('in');
        $recentTransactions = StockTransaction::query()
            ->with(['details.product', 'user'])
            ->where('type', 'in')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.stock.in', compact('products', 'suggestedNumber', 'recentTransactions'));
    }

    public function storeIn(StoreStockTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);

            $transaction = StockTransaction::query()->create([
                'transaction_number' => $data['transaction_number'],
                'user_id' => Auth::id(),
                'type' => 'in',
                'date' => $data['date'],
                'description' => $data['description'] ?? null,
            ]);

            StockTransactionDetail::query()->create([
                'stock_transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => (int) $data['quantity'],
            ]);

            $product->increment('stock', (int) $data['quantity']);
        });

        return redirect()
            ->route('admin.stock-in.index')
            ->with('success', 'Transaksi barang masuk berhasil disimpan dan stok produk telah bertambah.');
    }

    public function indexOut(): View
    {
        $products = Product::query()->with('category')->orderBy('name')->get();
        $suggestedNumber = $this->generateTransactionNumber('out');
        $recentTransactions = StockTransaction::query()
            ->with(['details.product', 'user'])
            ->where('type', 'out')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.stock.out', compact('products', 'suggestedNumber', 'recentTransactions'));
    }

    public function storeOut(StoreStockTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);
            $qty = (int) $data['quantity'];

            if ($qty > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi. Stok tersedia saat ini: {$product->stock} unit.",
                ]);
            }

            $transaction = StockTransaction::query()->create([
                'transaction_number' => $data['transaction_number'],
                'user_id' => Auth::id(),
                'type' => 'out',
                'date' => $data['date'],
                'description' => $data['description'] ?? null,
            ]);

            StockTransactionDetail::query()->create([
                'stock_transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $qty,
            ]);

            $product->decrement('stock', $qty);
        });

        return redirect()
            ->route('admin.stock-out.index')
            ->with('success', 'Transaksi barang keluar berhasil disimpan dan stok produk telah diperbarui.');
    }

    private function generateTransactionNumber(string $type): string
    {
        $prefix = $type === 'in' ? 'TRX-IN-' : 'TRX-OUT-';
        $today = now()->format('Ymd');
        $base = $prefix . $today . '-';

        $countToday = StockTransaction::query()
            ->where('transaction_number', 'like', $base . '%')
            ->count();

        $sequence = $countToday + 1;

        do {
            $candidate = $base . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
            $exists = StockTransaction::query()->where('transaction_number', $candidate)->exists();
            $sequence++;
        } while ($exists);

        return $candidate;
    }
}

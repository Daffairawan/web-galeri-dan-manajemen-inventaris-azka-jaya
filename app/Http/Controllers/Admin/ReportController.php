<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockTransactionDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $type = $request->input('type', 'all');

        $baseQuery = StockTransactionDetail::query()
            ->with(['transaction.user', 'product.category'])
            ->join('stock_transactions', 'stock_transactions.id', '=', 'stock_transaction_details.stock_transaction_id')
            ->select('stock_transaction_details.*')
            ->whereDate('stock_transactions.date', '>=', $startDate)
            ->whereDate('stock_transactions.date', '<=', $endDate);

        if (in_array($type, ['in', 'out'], true)) {
            $baseQuery->where('stock_transactions.type', $type);
        }

        $transactions = (clone $baseQuery)
            ->orderByDesc('stock_transactions.date')
            ->orderByDesc('stock_transaction_details.id')
            ->get();

        $totalIn = (int) $transactions->filter(fn ($d) => $d->transaction->type === 'in')->sum('quantity');
        $totalOut = (int) $transactions->filter(fn ($d) => $d->transaction->type === 'out')->sum('quantity');

        $products = Product::query()
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'type',
            'transactions',
            'totalIn',
            'totalOut',
            'products'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $type = $request->input('type', 'all');

        $query = StockTransactionDetail::query()
            ->with(['transaction.user', 'product'])
            ->join('stock_transactions', 'stock_transactions.id', '=', 'stock_transaction_details.stock_transaction_id')
            ->select('stock_transaction_details.*')
            ->whereDate('stock_transactions.date', '>=', $startDate)
            ->whereDate('stock_transactions.date', '<=', $endDate);

        if (in_array($type, ['in', 'out'], true)) {
            $query->where('stock_transactions.type', $type);
        }

        $rows = $query->orderByDesc('stock_transactions.date')->get();
        $filename = "laporan-inventaris-azkajaya-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['No Transaksi', 'Tanggal', 'Jenis', 'Kode Produk', 'Nama Produk', 'Jumlah', 'Admin', 'Keterangan']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->transaction->transaction_number,
                    $row->transaction->date->format('Y-m-d'),
                    $row->transaction->type === 'in' ? 'Barang Masuk' : 'Barang Keluar',
                    $row->product->code ?? '-',
                    $row->product->name ?? '-',
                    $row->quantity,
                    $row->transaction->user->name ?? '-',
                    $row->transaction->description ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

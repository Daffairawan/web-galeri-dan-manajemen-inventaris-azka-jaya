<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockTransactionDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockTransactionDetail::query()
            ->with(['transaction.user', 'product.category'])
            ->join('stock_transactions', 'stock_transactions.id', '=', 'stock_transaction_details.stock_transaction_id')
            ->select('stock_transaction_details.*');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('stock_transactions.transaction_number', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($pq) => $pq->withTrashed()->where('name', 'like', "%{$search}%"));
            });
        }

        if ($type = $request->input('type')) {
            if (in_array($type, ['in', 'out'], true)) {
                $query->where('stock_transactions.type', $type);
            }
        }

        if ($startDate = $request->input('start_date')) {
            $query->whereDate('stock_transactions.date', '>=', $startDate);
        }

        if ($endDate = $request->input('end_date')) {
            $query->whereDate('stock_transactions.date', '<=', $endDate);
        }

        $histories = $query
            ->orderByDesc('stock_transactions.date')
            ->orderByDesc('stock_transaction_details.id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.history.index', compact('histories'));
    }
}

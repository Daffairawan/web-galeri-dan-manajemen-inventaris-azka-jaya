<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransactionDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::query()->count();
        $totalCategories = Category::query()->count();
        $totalStock = (int) Product::query()->sum('stock');
        $lowStockProducts = Product::query()
            ->with('category')
            ->lowStock()
            ->orderBy('stock')
            ->limit(6)
            ->get();
        $lowStockCount = Product::query()->lowStock()->count();

        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $dailyTotals = StockTransactionDetail::query()
            ->join('stock_transactions', 'stock_transactions.id', '=', 'stock_transaction_details.stock_transaction_id')
            ->whereBetween('stock_transactions.date', [$startDate->toDateString(), $endDate->toDateString()])
            ->select(
                'stock_transactions.date',
                'stock_transactions.type',
                DB::raw('SUM(stock_transaction_details.quantity) as total_qty')
            )
            ->groupBy('stock_transactions.date', 'stock_transactions.type')
            ->get();

        $chartDays = [];
        $maxChartValue = 10;

        for ($i = 6; $i >= 0; $i--) {
            $dateObj = Carbon::now()->subDays($i);
            $dateStr = $dateObj->toDateString();

            $inQty = (int) $dailyTotals
                ->where('date', $dateObj->copy()->startOfDay())
                ->where('type', 'in')
                ->sum('total_qty');

            if ($inQty === 0) {
                $inQty = (int) $dailyTotals->filter(fn ($row) => Carbon::parse($row->date)->toDateString() === $dateStr && $row->type === 'in')->sum('total_qty');
            }

            $outQty = (int) $dailyTotals->filter(fn ($row) => Carbon::parse($row->date)->toDateString() === $dateStr && $row->type === 'out')->sum('total_qty');

            $maxChartValue = max($maxChartValue, $inQty, $outQty);

            $chartDays[] = [
                'label' => $dateObj->translatedFormat('D'),
                'full_date' => $dateObj->translatedFormat('d M'),
                'in' => $inQty,
                'out' => $outQty,
            ];
        }

        $recentActivities = StockTransactionDetail::query()
            ->with(['transaction.user', 'product'])
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'lowStockCount',
            'lowStockProducts',
            'chartDays',
            'maxChartValue',
            'recentActivities'
        ));
    }
}

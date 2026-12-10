<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $kpis = $this->getKpiSummary();
        $todaySales = $kpis['today_sales'];
        $todayTransactionsCount = $kpis['today_transactions_count'];
        $lowStockCount = $kpis['low_stock_count'];
        $unpaidReceivables = $kpis['unpaid_receivables'];

        // Low Stock Products list
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock_alert')
            ->with('category')
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        // 5. Fulfillment & Courier Metrics
        $pendingWarehouseOrders = Transaction::whereIn('order_status', ['pending', 'packing'])->count();
        $activeDeliveries = Transaction::where('order_status', 'shipped')->count();

        // 6. Recent Transactions
        $recentTransactions = Transaction::with(['user', 'shippingMethod', 'courier'])
            ->latest()
            ->take(7)
            ->get();

        // 7. Initial 7-day chart payload for instant SSR render
        $chartData = $this->getSalesChartData(7);

        return view('dashboard.index', compact(
            'todaySales',
            'todayTransactionsCount',
            'lowStockCount',
            'lowStockProducts',
            'unpaidReceivables',
            'pendingWarehouseOrders',
            'activeDeliveries',
            'recentTransactions',
            'chartData'
        ));
    }

    public function apiSalesChart(Request $request): JsonResponse
    {
        $days = (int) $request->query('days', 7);
        if (! in_array($days, [7, 14, 30], true)) {
            $days = 7;
        }

        $data = $this->getSalesChartData($days);
        $data['kpis'] = $this->getKpiSummary();

        return response()->json($data);
    }

    /**
     * Compute live KPI summary metrics for the dashboard cards.
     *
     * @return array{today_sales: float, today_transactions_count: int, low_stock_count: int, unpaid_receivables: float}
     */
    private function getKpiSummary(): array
    {
        $today = Carbon::today();

        $todaySales = (float) Transaction::whereDate('created_at', $today)
            ->where('payment_status', '!=', 'void')
            ->sum('paid_amount');

        $todayTransactionsCount = (int) Transaction::whereDate('created_at', $today)
            ->where('payment_status', '!=', 'void')
            ->count();

        $lowStockCount = (int) Product::whereColumn('stock', '<=', 'min_stock_alert')->count();

        $unpaidReceivables = (float) Transaction::whereIn('payment_status', ['unpaid', 'dp'])
            ->where('order_status', '!=', 'cancelled')
            ->get()
            ->sum(fn ($trx) => $trx->remaining_amount);

        return [
            'today_sales' => $todaySales,
            'today_transactions_count' => $todayTransactionsCount,
            'low_stock_count' => $lowStockCount,
            'unpaid_receivables' => $unpaidReceivables,
        ];
    }

    /**
     * Build structured chart data for the last N days.
     *
     * @return array{labels: array<int, string>, sales: array<int, float>, counts: array<int, int>, dates: array<int, string>}
     */
    private function getSalesChartData(int $days): array
    {
        $labels = [];
        $sales = [];
        $counts = [];
        $dates = [];

        $startDate = Carbon::today()->subDays($days - 1);

        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateStr = $date->format('Y-m-d');
            $label = $date->translatedFormat('d M');

            $daySum = (float) Transaction::whereDate('created_at', $dateStr)
                ->where('payment_status', '!=', 'void')
                ->sum('paid_amount');

            $dayCount = (int) Transaction::whereDate('created_at', $dateStr)
                ->where('payment_status', '!=', 'void')
                ->count();

            $labels[] = $label;
            $dates[] = $dateStr;
            $sales[] = $daySum;
            $counts[] = $dayCount;
        }

        return [
            'labels' => $labels,
            'sales' => $sales,
            'counts' => $counts,
            'dates' => $dates,
        ];
    }
}

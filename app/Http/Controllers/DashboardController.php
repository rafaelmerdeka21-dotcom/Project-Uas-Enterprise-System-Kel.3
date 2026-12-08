<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->isStaff()) {
            return $this->staffDashboard($user);
        }

        $assistantConfigured = filled(config('services.gemini.api_key'));
        $today = now()->format('Y-m-d');
        $startOfMonth = now()->startOfMonth()->format('Y-m-d H:i:s');
        $endOfMonth = now()->endOfMonth()->format('Y-m-d H:i:s');

        // Executive Statistics
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $totalCustomers = Customer::count();

        // Omzet & Transaksi
        $todaySalesAmount = Sale::whereDate('sale_date', $today)->sum('total_amount');
        $todaySalesCount = Sale::whereDate('sale_date', $today)->count();

        $monthSalesAmount = Sale::whereBetween('sale_date', [$startOfMonth, $endOfMonth])->sum('total_amount');
        $monthPurchasesAmount = Purchase::whereBetween('purchase_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->where('status', '!=', 'canceled')
            ->sum('total_amount');

        // Sales chart for the current month and the previous five months.
        $chartEnd = now()->endOfMonth();
        $chartStart = $chartEnd->copy()->startOfMonth()->subMonths(5);
        $dailySalesTotals = Sale::query()
            ->whereBetween('sale_date', [$chartStart, $chartEnd])
            ->selectRaw('DATE(sale_date) as sale_day, SUM(total_amount) as total_amount')
            ->groupByRaw('DATE(sale_date)')
            ->pluck('total_amount', 'sale_day');

        $monthlySalesTotals = [];
        foreach ($dailySalesTotals as $saleDay => $amount) {
            $month = substr((string) $saleDay, 0, 7);
            $monthlySalesTotals[$month] = ($monthlySalesTotals[$month] ?? 0) + (float) $amount;
        }

        $salesChart = collect(range(5, 0))
            ->map(function (int $monthsAgo) use ($chartEnd, $monthlySalesTotals): array {
                $date = $chartEnd->copy()->startOfMonth()->subMonths($monthsAgo);
                $localizedDate = $date->locale('id');

                return [
                    'month' => $localizedDate->translatedFormat('M'),
                    'year' => $date->format('Y'),
                    'month_label' => $localizedDate->translatedFormat('F Y'),
                    'amount' => (float) ($monthlySalesTotals[$date->format('Y-m')] ?? 0),
                ];
            })
            ->all();

        $salesChartMaxAmount = max(array_column($salesChart, 'amount'));
        $salesChart = array_map(
            static fn (array $bar): array => [
                ...$bar,
                'height' => $salesChartMaxAmount > 0
                    ? round(($bar['amount'] / $salesChartMaxAmount) * 100, 2)
                    : 0,
            ],
            $salesChart,
        );
        $salesChartTotal = array_sum(array_column($salesChart, 'amount'));
        $salesChartHasData = $monthlySalesTotals !== [];
        $formatChartAxisAmount = static function (float $amount): string {
            if ($amount >= 1_000_000) {
                return 'Rp'.number_format($amount / 1_000_000, 1, ',', '.').' jt';
            }

            if ($amount >= 1_000) {
                return 'Rp'.number_format($amount / 1_000, 1, ',', '.').' rb';
            }

            return 'Rp'.number_format($amount, 0, ',', '.');
        };
        $salesChartMaxLabel = $formatChartAxisAmount($salesChartMaxAmount);
        $salesChartMidpointLabel = $formatChartAxisAmount($salesChartMaxAmount / 2);

        // Stock Alerts
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('stock', '>', 0)
            ->take(5)
            ->get();

        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0)->count();

        // Recent Sales
        $recentSales = Sale::with(['customer', 'user'])
            ->latest('sale_date')
            ->take(5)
            ->get();

        // Top Selling Products
        $topProducts = SaleDetail::select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'assistantConfigured',
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'totalCustomers',
            'todaySalesAmount',
            'todaySalesCount',
            'monthSalesAmount',
            'monthPurchasesAmount',
            'salesChart',
            'salesChartTotal',
            'salesChartHasData',
            'salesChartMaxLabel',
            'salesChartMidpointLabel',
            'lowStockProducts',
            'lowStockCount',
            'outOfStockCount',
            'recentSales',
            'topProducts'
        ));
    }

    private function staffDashboard(User $user): View
    {
        $todaySales = $user->sales()->whereDate('sale_date', now()->toDateString());
        $monthSales = $user->sales()->whereBetween('sale_date', [
            now()->startOfMonth()->startOfDay(),
            now()->endOfMonth()->endOfDay(),
        ]);

        $todaySalesAmount = (clone $todaySales)->sum('total_amount');
        $todaySalesCount = $todaySales->count();
        $monthSalesAmount = (clone $monthSales)->sum('total_amount');
        $monthSalesCount = $monthSales->count();
        $recentSales = $user->sales()
            ->with('customer')
            ->latest('sale_date')
            ->take(5)
            ->get();

        $totalProducts = Product::count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')
            ->where('stock', '>', 0)
            ->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();

        return view('dashboard.staff', compact(
            'todaySalesAmount',
            'todaySalesCount',
            'monthSalesAmount',
            'monthSalesCount',
            'recentSales',
            'totalProducts',
            'lowStockCount',
            'outOfStockCount'
        ));
    }
}

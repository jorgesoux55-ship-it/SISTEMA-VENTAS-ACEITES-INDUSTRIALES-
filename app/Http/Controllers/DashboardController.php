<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockEntry;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = now()->toDateString();

        $salesTodayQuery = Sale::where('status', 'completada')
            ->whereDate('sale_date', $today);

        $salesTodayCount = (clone $salesTodayQuery)->count();
        $salesTodayTotal = (float) (clone $salesTodayQuery)->sum('total_amount');

        $entriesTodayCount = StockEntry::where('status', 'registrada')
            ->whereDate('entry_date', $today)
            ->count();

        $activeProductsCount = Product::active()->count();
        $lowStockCount = Product::lowStock()->count();

        // Worker gets dedicated Red-Bull-style visual Sales & Showroom view
        if ($user->isWorker()) {
            $mySalesTodayCount = Sale::where('status', 'completada')
                ->where('user_id', $user->id)
                ->whereDate('sale_date', $today)
                ->count();

            $mySalesTodayTotal = (float) Sale::where('status', 'completada')
                ->where('user_id', $user->id)
                ->whereDate('sale_date', $today)
                ->sum('total_amount');

            $products = Product::active()
                ->with(['category', 'brand'])
                ->where('stock', '>', 0)
                ->orderBy('name')
                ->get();

            $categories = Category::orderBy('name')->get();
            $customers = Customer::where('is_active', true)->orderBy('name')->get(['id', 'name', 'document_number', 'phone']);
            $vehicles = Vehicle::orderBy('plate')->get(['id', 'customer_id', 'plate', 'brand_model', 'recommended_viscosity', 'last_mileage']);

            $recentMySales = Sale::with(['customer', 'vehicle'])
                ->where('user_id', $user->id)
                ->latest('sale_date')
                ->limit(5)
                ->get();

            return view('dashboard_worker', compact(
                'salesTodayCount',
                'salesTodayTotal',
                'mySalesTodayCount',
                'mySalesTodayTotal',
                'activeProductsCount',
                'lowStockCount',
                'products',
                'categories',
                'customers',
                'vehicles',
                'recentMySales'
            ));
        }

        // Owner Executive Scroll-Interactive Dashboard
        $monthStart = now()->startOfMonth();

        $monthRevenue = (float) Sale::where('status', 'completada')
            ->where('sale_date', '>=', $monthStart)
            ->sum('total_amount');

        $monthSalesCount = Sale::where('status', 'completada')
            ->where('sale_date', '>=', $monthStart)
            ->count();

        $monthCostOfGoods = (float) SaleItem::whereHas('sale', function ($q) use ($monthStart) {
            $q->where('status', 'completada')->where('sale_date', '>=', $monthStart);
        })->sum(DB::raw('quantity * unit_cost_snapshot'));

        $monthProfit = $monthRevenue - $monthCostOfGoods;
        $profitMargin = $monthRevenue > 0 ? round(($monthProfit / $monthRevenue) * 100, 1) : 0;

        $inventoryCostValue = (float) Product::active()
            ->sum(DB::raw('stock * cost_price'));

        $inventorySaleValue = (float) Product::active()
            ->sum(DB::raw('stock * sale_price'));

        $monthPurchases = (float) StockEntry::where('status', 'registrada')
            ->where('entry_date', '>=', $monthStart->toDateString())
            ->sum('total_cost');

        // Last 7 days daily sales chart data
        $rawDaily = Sale::where('status', 'completada')
            ->where('sale_date', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(sale_date) as day, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('total', 'day');

        $last7DaysSales = collect(range(6, 0))->map(function (int $daysAgo) use ($rawDaily) {
            $date = now()->subDays($daysAgo);
            $key = $date->toDateString();

            return [
                'label' => $date->format('d/m'),
                'day_name' => ucfirst($date->locale('es')->isoFormat('ddd')),
                'total' => (float) ($rawDaily[$key] ?? 0),
            ];
        });

        // Payment breakdown for current month
        $paymentBreakdown = Sale::where('status', 'completada')
            ->where('sale_date', '>=', $monthStart)
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->map(function ($row) use ($monthRevenue) {
                $total = (float) $row->total;

                return [
                    'method' => Sale::PAYMENT_METHODS[$row->payment_method] ?? ucfirst($row->payment_method),
                    'count' => (int) $row->count,
                    'total' => $total,
                    'pct' => $monthRevenue > 0 ? round(($total / $monthRevenue) * 100, 1) : 0,
                ];
            });

        // Top selling products (month)
        $topProducts = SaleItem::with('product.category')
            ->whereHas('sale', fn ($q) => $q->where('status', 'completada')->where('sale_date', '>=', $monthStart))
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_amount')
            ->groupBy('product_id')
            ->orderByDesc('total_amount')
            ->limit(5)
            ->get();

        // Sales by staff (month)
        $salesByUser = Sale::with('user')
            ->where('status', 'completada')
            ->where('sale_date', '>=', $monthStart)
            ->selectRaw('user_id, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();

        // Warehouse & Category distribution
        $stockByCategory = Category::withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get()
            ->map(function (Category $cat) {
                $stats = Product::active()
                    ->where('category_id', $cat->id)
                    ->selectRaw('COALESCE(SUM(stock), 0) as units, COALESCE(SUM(stock * cost_price), 0) as cost_val')
                    ->first();

                return [
                    'name' => $cat->name,
                    'type' => $cat->typeLabel(),
                    'products_count' => $cat->products_count,
                    'units' => (float) ($stats->units ?? 0),
                    'cost_val' => (float) ($stats->cost_val ?? 0),
                ];
            });

        $outOfStockCount = Product::active()->where('stock', '<=', 0)->count();
        $healthyStockCount = Product::active()->whereColumn('stock', '>', 'min_stock')->count();

        $lowStockProducts = Product::with(['category', 'brand'])
            ->lowStock()
            ->orderByRaw('stock - min_stock ASC')
            ->limit(10)
            ->get();

        $recentMovements = InventoryMovement::with(['product', 'user', 'sale', 'stockEntry'])
            ->latest()
            ->limit(10)
            ->get();

        $recentEntries = StockEntry::with(['supplier', 'user'])
            ->latest('entry_date')
            ->latest('id')
            ->limit(5)
            ->get();

        $recentSales = Sale::with(['user', 'customer', 'vehicle'])
            ->latest('sale_date')
            ->limit(6)
            ->get();

        $movementCounts = InventoryMovement::where('created_at', '>=', $monthStart)
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('dashboard_owner', compact(
            'salesTodayCount',
            'salesTodayTotal',
            'entriesTodayCount',
            'activeProductsCount',
            'lowStockCount',
            'outOfStockCount',
            'healthyStockCount',
            'monthRevenue',
            'monthSalesCount',
            'monthProfit',
            'profitMargin',
            'inventoryCostValue',
            'inventorySaleValue',
            'monthPurchases',
            'last7DaysSales',
            'paymentBreakdown',
            'topProducts',
            'salesByUser',
            'stockByCategory',
            'lowStockProducts',
            'recentMovements',
            'recentEntries',
            'recentSales',
            'movementCounts'
        ));
    }
}

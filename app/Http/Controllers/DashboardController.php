<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // ملخص الإحصائيات الرئيسية
    public function summary()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        return response()->json([
            'success' => true,
            'data' => [
                'total_orders' => Order::count(),
                'total_revenue' => Order::sum('total'),
                'total_products' => Product::where('active', true)->count(),
                'total_customers' => User::count(),

                'today_orders' => Order::whereDate('created_at', $today)->count(),
                'today_revenue' => Order::whereDate('created_at', $today)->sum('total'),

                'month_orders' => Order::whereBetween('created_at', [$thisMonth, now()])->count(),
                'month_revenue' => Order::whereBetween('created_at', [$thisMonth, now()])->sum('total'),

                'low_stock_products' => Product::where('stock', '<', 10)->count(),
                'out_of_stock' => Product::where('stock', '=', 0)->count()
            ]
        ]);
    }

    // تقرير المبيعات
    public function sales(Request $request)
    {
        $period = $request->get('period', '7'); // days
        $startDate = Carbon::now()->subDays($period);

        $salesData = Order::selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue')
                         ->whereBetween('created_at', [$startDate, now()])
                         ->groupBy('date')
                         ->orderBy('date')
                         ->get();

        return response()->json([
            'success' => true,
            'period' => $period,
            'data' => $salesData
        ]);
    }

    // أفضل المنتجات المباعة
    public function topProducts(Request $request)
    {
        $limit = $request->get('limit', 10);

        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_sold, SUM(quantity * price) as revenue')
                               ->groupBy('product_id')
                               ->orderByDesc('total_sold')
                               ->limit($limit)
                               ->with('product')
                               ->get();

        return response()->json([
            'success' => true,
            'data' => $topProducts
        ]);
    }

    // إحصائيات الفئات
    public function categoryStats()
    {
        $categoryStats = DB::table('categories')
                          ->leftJoin('products', 'categories.id', '=', 'products.category_id')
                          ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                          ->selectRaw('
                              categories.id,
                              categories.name,
                              COUNT(DISTINCT products.id) as total_products,
                              COUNT(DISTINCT order_items.id) as items_sold,
                              SUM(order_items.quantity) as total_quantity_sold
                          ')
                          ->groupBy('categories.id', 'categories.name')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $categoryStats
        ]);
    }

    // إحصائيات حالة الطلبات
    public function orderStatus()
    {
        $statuses = Order::selectRaw('status, COUNT(*) as count, SUM(total) as revenue')
                        ->groupBy('status')
                        ->get();

        return response()->json([
            'success' => true,
            'data' => $statuses
        ]);
    }

    // الجرد المالي
    public function inventory()
    {
        $inventory = Product::selectRaw('
            id,
            name,
            price,
            stock,
            (price * stock) as total_value
        ')
        ->where('active', true)
        ->orderBy('stock', 'desc')
        ->get();

        $totalValue = Product::selectRaw('SUM(price * stock) as total_value')
                            ->where('active', true)
                            ->first();

        return response()->json([
            'success' => true,
            'data' => $inventory,
            'total_value' => $totalValue->total_value ?? 0,
            'total_items' => Product::where('active', true)->sum('stock')
        ]);
    }

    // العملاء الأفضل
    public function topCustomers(Request $request)
    {
        $limit = $request->get('limit', 10);

        $topCustomers = User::selectRaw('users.id, users.name, users.email, COUNT(orders.id) as orders_count, SUM(orders.total) as total_spent')
                           ->leftJoin('orders', 'users.id', '=', 'orders.user_id')
                           ->groupBy('users.id', 'users.name', 'users.email')
                           ->orderByDesc('total_spent')
                           ->limit($limit)
                           ->get();

        return response()->json([
            'success' => true,
            'data' => $topCustomers
        ]);
    }

    // تقرير شامل
    public function report(Request $request)
    {
        $period = $request->get('period', 'month'); // day, week, month, year

        $startDate = match($period) {
            'day' => Carbon::today(),
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            'year' => Carbon::now()->startOfYear(),
            default => Carbon::now()->startOfMonth()
        };

        $orders = Order::whereBetween('created_at', [$startDate, now()])->get();

        $report = [
            'period' => $period,
            'date_range' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => now()->format('Y-m-d')
            ],
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total'),
            'total_discount' => $orders->sum('discount'),
            'net_revenue' => $orders->sum('total') + $orders->sum('discount'),
            'average_order_value' => $orders->count() > 0 ? $orders->sum('total') / $orders->count() : 0,
            'orders_by_status' => $orders->groupBy('status')->map->count(),
            'top_products' => OrderItem::whereIn('order_id', $orders->pluck('id'))
                                      ->selectRaw('product_id, SUM(quantity) as total_sold')
                                      ->with('product')
                                      ->groupBy('product_id')
                                      ->orderByDesc('total_sold')
                                      ->limit(5)
                                      ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $report
        ]);
    }

    // تحميل التقرير كـ Excel
    public function exportReport(Request $request)
    {
        // سيتم تطويره لاحقاً مع مكتبة Excel
        return response()->json([
            'success' => false,
            'message' => 'قيد التطوير'
        ]);
    }
}

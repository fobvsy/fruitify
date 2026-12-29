<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();

        $stockHealth = [
            'healthy' => Product::where('stock', '>', 10)->count(),
            'low' => Product::whereBetween('stock', [1, 10])->count(),
            'empty' => Product::where('stock', 0)->count(),
        ];

        $orderBreakdown = [
            'pending' => Order::where('order_status', Order::STATUS_PENDING)->count(),
            'in_progress' => Order::whereIn('order_status', [Order::STATUS_DIPROSES, Order::STATUS_DIKIRIM])->count(),
            'completed' => Order::where('order_status', Order::STATUS_SELESAI)->count(),
            'cancelled' => Order::where('order_status', Order::STATUS_DIBATALKAN)->count(),
        ];

        $totalOrders = array_sum($orderBreakdown);
        $completedRevenue = (float) Order::where('order_status', Order::STATUS_SELESAI)->sum('total_amount');
        $pendingRevenue = (float) Order::whereIn('order_status', [
            Order::STATUS_PENDING,
            Order::STATUS_DIPROSES,
            Order::STATUS_DIKIRIM,
        ])->sum('total_amount');
        $avgOrderValue = $orderBreakdown['completed'] > 0
            ? $completedRevenue / $orderBreakdown['completed']
            : 0.0;

        $stats = [
            'products' => $totalProducts,
            'orders' => $totalOrders,
            'pending_orders' => $orderBreakdown['pending'],
            'in_progress_orders' => $orderBreakdown['in_progress'],
            'completed_orders' => $orderBreakdown['completed'],
            'revenue' => $completedRevenue,
            'pending_revenue' => $pendingRevenue,
            'avg_order_value' => $avgOrderValue,
            'students' => User::where('role', User::ROLE_MAHASISWA)->count(),
            'articles' => EducationArticle::count(),
            'published_articles' => EducationArticle::published()->count(),
            'linked_articles' => EducationArticle::has('products')->count(),
        ];

        $topSellingProducts = OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('order_status', '!=', Order::STATUS_DIBATALKAN))
            ->selectRaw('product_id, product_name, SUM(quantity) as total_sold, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'stockHealth',
            'orderBreakdown',
            'topSellingProducts',
            'recentOrders'
        ));
    }
}

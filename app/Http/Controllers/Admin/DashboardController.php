<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\EducationArticle;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('order_status', Order::STATUS_PENDING)->count(),
            'revenue' => (float) Order::where('order_status', Order::STATUS_SELESAI)->sum('total_amount'),
            'students' => User::where('role', User::ROLE_MAHASISWA)->count(),
            'articles' => EducationArticle::count(),
            'published_articles' => EducationArticle::published()->count(),
        ];

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }
}

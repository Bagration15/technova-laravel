<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'total_products' => Product::count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'total_users' => User::count(),
        ];
        
        // Ventas de los últimos 7 días
        $salesLastWeek = Order::where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Productos más vendidos
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', 'products.id', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        // Órdenes recientes
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();
        
        // Productos con bajo stock
        $lowStockProducts = Product::where('stock', '>', 0)
            ->where('stock', '<', 5)
            ->orderBy('stock')
            ->get();
        
        return view('admin.dashboard', compact(
            'stats', 
            'salesLastWeek', 
            'topProducts', 
            'recentOrders',
            'lowStockProducts'
        ));
    }
}

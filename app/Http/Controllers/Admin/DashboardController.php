<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalReservations = Reservation::count();

        $todaySales = Order::where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $pendingOrders = Order::where('order_status', 'pending')->count();
        $recentOrders = Order::with('items')->latest()->take(6)->get();
        $recentReservations = Reservation::with('table')->latest()->take(5)->get();

        $bestsellers = Product::where('is_bestseller', true)->take(5)->get();

        // Monthly revenue for the last 6 months
        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->select(
                DB::raw('MONTHNAME(created_at) as month_name'),
                DB::raw('MONTH(created_at) as month_num'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('month_name', 'month_num')
            ->orderBy('month_num', 'asc')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'totalReservations',
            'todaySales',
            'pendingOrders',
            'recentOrders',
            'recentReservations',
            'bestsellers',
            'monthlyRevenue'
        ));
    }
}

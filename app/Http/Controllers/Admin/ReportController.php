<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');

        $salesSummary = Order::where('payment_status', 'paid')
            ->select(
                DB::raw('COUNT(id) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue'),
                DB::raw('AVG(total_amount) as average_order_value')
            )->first();

        $topSellingProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as units_sold'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('product_name')
            ->orderBy('units_sold', 'desc')
            ->take(10)
            ->get();

        $reservationsStats = Reservation::select('status', DB::raw('COUNT(id) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.reports.index', compact('salesSummary', 'topSellingProducts', 'reservationsStats', 'period'));
    }
}

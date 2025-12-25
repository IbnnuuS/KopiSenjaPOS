<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Query orders within date range (inclusive)
        // Using whereDate to ignore time part
        $ordersQuery = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('status', 'PAID');

        // Summaries
        $totalTransactions = $ordersQuery->count();
        $totalTurnover = $ordersQuery->sum('total');
        // $totalTax = $ordersQuery->sum('tax_amount'); // Optional

        // Payment Method Breakdown
        // Only if we want to show it. Let's do a simple count/sum.
        $cashTotal = (clone $ordersQuery)->where('payment_method', 'CASH')->sum('total');
        $qrisTotal = (clone $ordersQuery)->where('payment_method', 'QRIS')->sum('total');

        // Top Selling Menus
        $topMenus = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereDate('orders.created_at', '>=', $startDate)
            ->whereDate('orders.created_at', '<=', $endDate)
            ->where('orders.status', 'PAID')
            ->select('menu_name_snapshot', DB::raw('sum(qty) as total_qty'), DB::raw('sum(line_total) as total_revenue'))
            ->groupBy('menu_name_snapshot')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        // Recent Transactions (Limit 50 for performance)
        $recentOrders = $ordersQuery->latest()->limit(50)->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalTransactions',
            'totalTurnover',
            'cashTotal',
            'qrisTotal',
            'topMenus',
            'recentOrders'
        ));
    }
}

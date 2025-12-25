<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Summary Cards
        $today = now()->format('Y-m-d');

        $todayRevenue = \App\Models\Order::whereDate('created_at', $today)->sum('total');
        $todayOrders = \App\Models\Order::whereDate('created_at', $today)->count();
        $totalRevenue = \App\Models\Order::sum('total');
        $totalMenus = \App\Models\Menu::count();

        // 2. Recent Orders (Last 5)
        $recentOrders = \App\Models\Order::with('user')->latest()->take(5)->get();

        // 3. Sales Chart Data (Last 30 Days)
        $chartData = \App\Models\Order::selectRaw('DATE(created_at) as date, SUM(total) as revenue')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = $chartData->pluck('date');
        $revenues = $chartData->pluck('revenue');

        return view('admin.dashboard.index', compact(
            'todayRevenue',
            'todayOrders',
            'totalRevenue',
            'totalMenus',
            'recentOrders',
            'dates',
            'revenues'
        ));
    }
}

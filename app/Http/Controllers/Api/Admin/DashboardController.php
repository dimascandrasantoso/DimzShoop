<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\JokiOrder;
use App\Models\TopupOrder;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = JokiOrder::count() + TopupOrder::count();
        $totalSuccess = JokiOrder::where('status', 'completed')->count() + TopupOrder::where('status', 'completed')->count();
        $totalPending = JokiOrder::where('status', 'pending')->count() + TopupOrder::where('status', 'pending')->count();
        $totalRevenue = JokiOrder::where('status', 'completed')->sum('total_price') + TopupOrder::where('status', 'completed')->sum('total_price');

        $months = [];
        $counts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M Y');
            $jokiCount = JokiOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)->count();
            $topupCount = TopupOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)->count();
            $counts[] = $jokiCount + $topupCount;
        }

        return $this->success([
            'stats' => [
                'total_users' => $totalUsers,
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'total_success' => $totalSuccess,
                'total_pending' => $totalPending,
                'total_revenue' => $totalRevenue,
            ],
            'chart' => [
                'labels' => $months,
                'data' => $counts,
            ],
        ], 'Dashboard data');
    }
}

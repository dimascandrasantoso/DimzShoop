<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\JokiOrder;
use App\Models\TopupOrder;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = JokiOrder::count() + TopupOrder::count();
        $totalSuccess = JokiOrder::where('status', 'completed')->count() + TopupOrder::where('status', 'completed')->count();
        $totalPending = JokiOrder::where('status', 'pending')->count() + TopupOrder::where('status', 'pending')->count();
        $totalRevenue = JokiOrder::where('status', 'completed')->sum('total_price') + TopupOrder::where('status', 'completed')->sum('total_price');

        $transactionsData = $this->getMonthlyTransactions();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalProducts', 'totalOrders',
            'totalSuccess', 'totalPending', 'totalRevenue',
            'transactionsData'
        ));
    }

    private function getMonthlyTransactions()
    {
        $months = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $label = $month->format('M Y');
            $months[] = $label;

            $jokiCount = JokiOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $topupCount = TopupOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $counts[] = $jokiCount + $topupCount;
        }

        return ['labels' => $months, 'data' => $counts];
    }
}

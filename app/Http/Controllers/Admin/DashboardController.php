<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order; // Pastikan ini mengarah ke App\Models\Order
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = date('Y');
        $currentMonth = date('m');
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);

        // =========================================================
        // 1. DATA PENJUALAN BULANAN (GRAFIK GARIS TAHUNAN)
        // =========================================================
        $monthlySales = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_price) as total_sales')
        )
        ->whereYear('created_at', $currentYear)
        ->where('status', 'completed')
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $salesDataMonthly = array_fill(0, 12, 0); 

        foreach ($monthlySales as $sale) {
            $salesDataMonthly[$sale->month - 1] = $sale->total_sales;
        }

        // =========================================================
        // 2. DATA PENJUALAN HARIAN (GRAFIK GARIS BULANAN)
        // =========================================================
        $dailySales = Order::select(
            DB::raw('DATE(created_at) as sale_date'),
            DB::raw('SUM(total_price) as daily_sales')
        )
        ->whereYear('created_at', $currentYear)
        ->whereMonth('created_at', $currentMonth)
        ->where('status', 'completed')
        ->groupBy('sale_date')
        ->orderBy('sale_date')
        ->get();

        // Siapkan array data harian untuk Chart.js
        $days = range(1, $daysInMonth);
        $salesDataDaily = array_fill(0, $daysInMonth, 0);
        $dailyLabels = [];
        $currentMonthName = date('F');

        foreach ($days as $day) {
            $dailyLabels[] = $day;
        }

        foreach ($dailySales as $sale) {
            $dayIndex = (int)date('j', strtotime($sale->sale_date)) - 1; 
            $salesDataDaily[$dayIndex] = $sale->daily_sales;
        }

        // =========================================================
        // 3. DATA RINGKASAN (CARDS)
        // =========================================================
        $totalRevenue = Order::where('status', 'completed')->sum('total_price');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        
        return view('admin.dashboard', compact(
            'salesDataMonthly',
            'months', 
            'salesDataDaily',
            'dailyLabels',
            'currentMonthName',
            'totalRevenue', 
            'totalOrders', 
            'pendingOrders',
            'currentYear'
        ));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;


class DashboardController extends Controller
{
    //
    public function index()
    {
        // 1️⃣ Tổng số người dùng & sản phẩm
        $userCount = User::count();
        $productCount = Product::count();

        // 2️⃣ Doanh thu tháng và năm hiện tại
        $revenueMonth = Order::whereMonth('created_at', Carbon::now()->month)->sum('total_price');
        $revenueYear  = Order::whereYear('created_at', Carbon::now()->year)->sum('total_price');


        // 3️⃣ Doanh thu từng tháng (1–12)
        $monthlyRevenueRaw = Order::selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Bổ sung 0 cho tháng chưa có doanh thu
        $monthlyRevenue = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyRevenue[] = $monthlyRevenueRaw[$i] ?? 0;
        }

        // 4️⃣ (Tuỳ chọn) Nguồn doanh thu (demo)
        $revenueSources = [
            'Trực tiếp' => 55,
            'Mạng xã hội' => 30,
            'Giới thiệu' => 15,
        ];

        return view('admin.dashboard', compact(
            'userCount',
            'productCount',
            'revenueMonth',
            'revenueYear',
            'monthlyRevenue',
            'revenueSources'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 🧮 Thống kê tổng số
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalCustomers = Customer::count();
        $totalOrders = Order::count();

        // 💰 Tính tổng doanh thu (nếu có cột total_amount trong orders)
        $totalRevenue = Order::sum('total_amount');

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalCategories',
            'totalCustomers',
            'totalOrders',
            'totalRevenue'
        ));
    }
}

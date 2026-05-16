<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'booksCount' => Book::count(),
            'categoriesCount' => Category::count(),
            'ordersCount' => Order::count(),
            'recentOrders' => Order::latest()->take(5)->get(),
            'recentReviews' => Review::latest()->take(5)->get(),
    ]);
}
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request): View | RedirectResponse
    {
        $user = $request->user();

        // If user is admin, redirect to admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Get user's orders and reviews
        $orders = Order::where('user_id', $user->id)->latest()->get();
        $reviews = Review::where('user_id', $user->id)->latest()->get();

        // Get dashboard stats
        $totalOrders = $orders->count();
        $totalSpent = $orders->sum('total_amount');
        $totalReviews = $reviews->count();

        return view('dashboard', compact(
            'user',
            'orders',
            'reviews',
            'totalOrders',
            'totalSpent',
            'totalReviews'
        ));
    }
}

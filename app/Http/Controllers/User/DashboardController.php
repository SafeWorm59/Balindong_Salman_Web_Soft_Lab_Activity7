<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
    $user = auth()->user();
    return view('user.dashboard', [
        'user' => $user,
        'orders' => $user->orders()->latest()->take(5)->get(),
        'recentBooks' => $user->orders()->with('books')->get()->pluck('books')->flatten()->unique('id')->take(5),
        'reviews' => $user->reviews,
    ]);
}
}

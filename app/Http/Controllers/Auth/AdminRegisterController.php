<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class AdminRegisterController extends Controller
{
    // Admin registration code (can be changed or stored in config/env)
    const ADMIN_CODE = 'BOOK123ADMIN';

    /**
     * Display the admin registration view.
     */
    public function create(): View
    {
        // Admin registration disabled - always redirect to login with a message
        return redirect()->route('admin.login')->with('error', 'Admin registration is closed. Please contact your system administrator.');
    }

    /**
     * Handle an incoming admin registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // registration disabled – redirect to login
        return redirect()->route('admin.login')->with('error', 'Admin registration has been disabled.');
    }
}

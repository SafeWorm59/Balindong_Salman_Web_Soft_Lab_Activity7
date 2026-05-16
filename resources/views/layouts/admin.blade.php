<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin - PageTurner Bookstore')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-gray-100 relative overflow-x-hidden">
    <!-- Animated Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-10 -left-40 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-float" style="animation-delay: 0s"></div>
        <div class="absolute top-40 -right-40 w-80 h-80 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-float" style="animation-delay: 2s"></div>
        <div class="absolute bottom-20 left-40 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-float" style="animation-delay: 4s"></div>
    </div>

    <div class="relative z-10">
        <!-- Admin Navigation -->
        <nav class="bg-slate-800 border-b border-slate-700 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-white">
                            📚 Admin Dashboard
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm">
                            View Site
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-white px-3 py-2 text-sm">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Admin Content -->
        <div class="flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-slate-800 border-r border-slate-700 min-h-screen">
                <nav class="mt-6 space-y-1 px-2">
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-slate-700 hover:text-white @if(request()->routeIs('admin.dashboard')) bg-slate-700 text-white @endif">
                        📊 Dashboard
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-slate-700 hover:text-white @if(request()->routeIs('admin.books.*')) bg-slate-700 text-white @endif">
                        📕 Books
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-slate-700 hover:text-white @if(request()->routeIs('admin.categories.*')) bg-slate-700 text-white @endif">
                        🏷️ Categories
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-slate-700 hover:text-white @if(request()->routeIs('admin.users.*')) bg-slate-700 text-white @endif">
                        👥 Users
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-slate-700 hover:text-white @if(request()->routeIs('admin.orders.*')) bg-slate-700 text-white @endif">
                        📦 Orders
                    </a>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6 admin-content">
                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-900/50 border border-red-700 rounded text-red-200">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-900/50 border border-green-700 rounded text-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

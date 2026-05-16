<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PageTurner Bookstore')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
    <body class="font-sans antialiased bg-animated-gradient text-slate-800 relative overflow-x-hidden min-h-screen">
        <!-- Animated Sky Blue Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <!-- Floating sky blue orbs -->
            <div class="absolute top-20 -left-32 w-72 h-72 bg-skyblue-400/20 rounded-full mix-blend-screen blur-3xl opacity-40 animate-float-slow" style="animation-delay: 0s"></div>
            <div class="absolute top-1/2 -right-32 w-80 h-80 bg-skyblue-300/30 rounded-full mix-blend-screen blur-3xl opacity-40 animate-float-slow" style="animation-delay: 2s"></div>
            <div class="absolute bottom-20 left-1/4 w-64 h-64 bg-skyblue-500/25 rounded-full mix-blend-screen blur-3xl opacity-40 animate-float-slow" style="animation-delay: 4s"></div>
            
            <!-- Light aurora -->
            <div class="absolute top-0 left-0 right-0 h-80 bg-gradient-to-b from-skyblue-200/40 via-transparent to-skyblue-100/30 mix-blend-overlay blur-xl opacity-60 animate-aurora"></div>
            
            <!-- Shimmer overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-skyblue-200/10 via-white/5 to-skyblue-200/10 animate-shimmer"></div>
        </div>

        <!-- Fixed Glass Nav -->
        @include('partials.navigation')

        <!-- Main Content -->
        <div class="relative z-10 pt-20 pb-12">
            <!-- Flash Messages -->
            @include('partials.flash-messages')

            <!-- Centered Glass Container -->
            <main class="max-w-6xl mx-auto px-6 lg:px-12 py-12 space-y-12">
                <div class="glass-card p-8 lg:p-12 rounded-3xl">
                    @yield('content')
                </div>
            </main>

            @include('partials.footer')
        </div>

    @stack('scripts')
</body>
</html>
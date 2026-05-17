<nav class="fixed top-0 left-0 right-0 z-50 glass-card backdrop-blur-2xl border-b-white/40 shadow-2xl">
    <!-- Primary Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold bg-gradient-to-r from-indigo-500 to-indigo-600 bg-clip-text text-transparent drop-shadow-lg">
                    PageTurner
                </a>
            </div>


            <!-- Left Links (Home, Books, Categories) -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('home') }}" class="glass-button text-sm px-4 py-2">
                    Home
                </a>
                <a href="{{ route('books.index') }}" class="glass-button text-sm px-4 py-2">
                    Books
                </a>
                <a href="{{ route('categories.index') }}" class="glass-button text-sm px-4 py-2">
                    Categories
                </a>
            </div>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="glass-button bg-amber-400/90 text-amber-900 px-4 py-2">
                            📊 Admin
                        </a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="glass-button text-sm px-4 py-2">
                        Orders
                    </a>
                    <span class="text-sm text-slate-800 font-medium px-3 py-2 rounded-xl bg-white/50 backdrop-blur">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="glass-button text-sm px-4 py-2">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="glass-button text-xs px-3 py-2 bg-amber-400/90 hover:bg-amber-500/90 text-amber-900 font-semibold rounded-lg">
                        🔐 Admin
                    </a>
                    <a href="{{ route('login') }}" class="glass-button text-sm px-4 py-2">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="glass-button bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-sm px-6 py-2 shadow-2xl hover:shadow-purple-500/50">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button class="glass-button p-2 rounded-xl">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

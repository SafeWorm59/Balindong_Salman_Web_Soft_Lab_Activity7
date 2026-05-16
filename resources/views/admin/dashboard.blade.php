@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Admin Dashboard</h1>
        <div class="text-sm text-gray-400">{{ now()->format('l, F j, Y') }}</div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Books -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-blue-500 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Books</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalBooks }}</p>
                </div>
                <div class="text-4xl">📚</div>
            </div>
            <a href="{{ route('admin.books.index') }}" class="text-blue-400 hover:text-blue-300 text-sm mt-4 block">
                Manage Books →
            </a>
        </div>

        <!-- Total Categories -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-purple-500 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Categories</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalCategories }}</p>
                </div>
                <div class="text-4xl">🏷️</div>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-blue-400 hover:text-blue-300 text-sm mt-4 block">
                Manage Categories →
            </a>
        </div>

        <!-- Total Users -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-green-500 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Users</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalUsers }}</p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-blue-400 hover:text-blue-300 text-sm mt-4 block">
                View Users →
            </a>
        </div>

        <!-- Total Orders -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-orange-500 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Orders</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalOrders }}</p>
                </div>
                <div class="text-4xl">📦</div>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-blue-400 hover:text-blue-300 text-sm mt-4 block">
                View Orders →
            </a>
        </div>

        <!-- Total Revenue -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-yellow-500 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Revenue</p>
                    <p class="text-3xl font-bold text-white mt-2">${{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="text-4xl">💰</div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-700">
            <h2 class="text-xl font-bold">Recent Orders</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-700">
                            <td class="px-6 py-4">#{{ $order->id }}</td>
                            <td class="px-6 py-4">{{ $order->user->name }}</td>
                            <td class="px-6 py-4">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                    @if($order->status === 'pending') bg-yellow-900 text-yellow-200
                                    @elseif($order->status === 'completed') bg-green-900 text-green-200
                                    @elseif($order->status === 'cancelled') bg-red-900 text-red-200
                                    @else bg-blue-900 text-blue-200 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('orders.show', $order) }}" class="text-blue-400 hover:text-blue-300">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-400">No orders found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Books -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 border-b border-slate-700">
            <h2 class="text-xl font-bold">Recent Books</h2>
            <a href="{{ route('admin.books.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + Add Book
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($recentBooks as $book)
                        <tr class="hover:bg-slate-700">
                            <td class="px-6 py-4 font-medium">{{ $book->title }}</td>
                            <td class="px-6 py-4">{{ $book->category->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">${{ number_format($book->price, 2) }}</td>
                            <td class="px-6 py-4">{{ $book->stock }}</td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route('admin.books.edit', $book) }}" class="text-blue-400 hover:text-blue-300">Edit</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline" onsubmit="return confirm('Delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">No books found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'My Orders - PageTurner')

@section('content')

<div class="space-y-6">
    <h1 class="text-3xl font-light text-white">My Orders</h1>

    @if($orders->isEmpty())
        <div class="bg-surface-light rounded-xl shadow-lg p-8 text-center">
            <h2 class="text-xl font-medium text-gray-900 mb-2">No orders yet</h2>
            <p class="text-gray-600 mb-6">Start shopping to see your orders here!</p>
            <a href="{{ route('books.index') }}" class="bg-primary hover:bg-secondary text-white py-3 px-8 rounded-lg transition-colors duration-200 font-medium">
                Browse Books
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-surface-light rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Order #{{ $order->id }}</h3>
                            <p class="text-sm text-gray-600">Placed on {{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status === 'shipped') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                            <p class="text-lg font-semibold text-primary mt-1">${{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                {{ $order->orderItems->count() }} item{{ $order->orderItems->count() > 1 ? 's' : '' }}
                            </div>
                            <a href="{{ route('orders.show', $order) }}" class="text-primary hover:text-secondary font-medium">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
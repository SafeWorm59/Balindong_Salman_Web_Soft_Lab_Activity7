@extends('layouts.app')

@section('title', 'Order Details - PageTurner')

@section('content')

<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-light text-white">Order #{{ $order->id }}</h1>
        <a href="{{ route('orders.index') }}" class="text-primary hover:text-secondary font-medium">← Back to Orders</a>
    </div>

    @if($order->status === 'pending')
        <x-alert type="info" class="mb-6">
            Your order has been submitted and is currently pending approval by an administrator.
        </x-alert>
    @endif

    <!-- Order Information Card -->
    <div class="bg-surface-light rounded-xl shadow-lg p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div>
                <h2 class="text-lg font-medium text-gray-900 mb-4">Order Information</h2>
                <div class="space-y-2 text-sm">
                    <p><span class="font-medium text-gray-900">Order Date:</span> <span class="text-gray-600">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</span></p>
                    <p><span class="font-medium text-gray-900">Status:</span>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ml-2 mt-1
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status === 'shipped') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p><span class="font-medium text-gray-900">Total Amount:</span> <span class="text-primary font-semibold">${{ number_format($order->total_amount, 2) }}</span></p>
                </div>
            </div>
            <div>
                <h2 class="text-lg font-medium text-gray-900 mb-4">Shipping Information</h2>
                <div class="space-y-1 text-sm text-gray-600">
                    <p><span class="font-medium text-gray-900">Recipient:</span> {{ $order->shipping_name }}</p>
                    <p><span class="font-medium text-gray-900">Phone:</span> {{ $order->shipping_phone }}</p>
                    <p><span class="font-medium text-gray-900">Address:</span><br>
                        {{ $order->shipping_address_line1 }}
                        @if($order->shipping_address_line2)<br>{{ $order->shipping_address_line2 }}@endif<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                        {{ $order->shipping_country }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items Card -->
    <div class="bg-surface-light rounded-xl shadow-lg p-8">
        <h2 class="text-lg font-medium text-gray-900 mb-6">Order Items</h2>

        <div class="space-y-6">
            @foreach($order->orderItems as $item)
                <div class="flex items-center space-x-6 py-4 border-b border-gray-200 last:border-b-0">
                    <div class="flex-shrink-0">
                        @if($item->book->cover_image)
                            <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="h-20 w-16 object-cover rounded">
                        @else
                            <div class="h-20 w-16 bg-gray-200 rounded flex items-center justify-center">
                                <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <h3 class="font-medium text-gray-900 text-lg">{{ $item->book->title }}</h3>
                        <p class="text-sm text-gray-600">by {{ $item->book->author }}</p>
                    </div>

                    <div class="text-right min-w-max">
                        <p class="text-sm text-gray-600 mb-1">Qty: <span class="font-semibold text-gray-900">{{ $item->quantity }}</span></p>
                        <p class="text-sm text-gray-600 mb-1">Price: <span class="font-semibold text-gray-900">${{ number_format($item->unit_price, 2) }}</span></p>
                        <p class="text-primary font-semibold text-lg">${{ number_format($item->subtotal, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end pt-6 mt-6 border-t border-gray-300">
            <div class="text-right">
                <p class="text-lg font-medium text-gray-900">Order Total:</p>
                <p class="text-2xl font-bold text-primary">${{ number_format($order->total_amount, 2) }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
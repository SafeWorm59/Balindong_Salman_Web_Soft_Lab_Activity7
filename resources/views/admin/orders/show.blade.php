@extends('layouts.admin')

@section('title', 'Order Details - Admin')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold">Order #{{ $order->id }}</h1>

    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Order Information</h2>
        <div class="space-y-2 text-sm text-gray-200">
            <p><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        </div>

        @if($order->status === 'pending')
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="mt-4">
                @csrf
                @method('PUT')
                <label for="status" class="block text-sm font-medium text-gray-200">Change Status</label>
                <select name="status" id="status" class="mt-1 block w-1/2 rounded-md bg-slate-700 text-gray-200">
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <button type="submit" class="ml-2 bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded">Update</button>
            </form>
        @endif
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Shipping Information</h2>
        <div class="space-y-1 text-sm text-gray-200">
            <p><strong>Recipient:</strong> {{ $order->shipping_name }}</p>
            <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
            <p><strong>Address:</strong><br>
                {{ $order->shipping_address_line1 }}
                @if($order->shipping_address_line2)<br>{{ $order->shipping_address_line2 }}@endif<br>
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                {{ $order->shipping_country }}
            </p>
        </div>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Ordered Items</h2>
        <div class="space-y-4">
            @foreach($order->orderItems as $item)
                <div class="flex items-center space-x-4">
                    <div>
                        <img src="{{ asset('storage/' . ($item->book->cover_image ?? '')) }}" alt="" class="h-16 w-12 object-cover rounded">
                    </div>
                    <div class="flex-1 text-gray-200">
                        {{ $item->book->title }} &times; {{ $item->quantity }}
                    </div>
                    <div class="text-gray-200">${{ number_format($item->subtotal,2) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
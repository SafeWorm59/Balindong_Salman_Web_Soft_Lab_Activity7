@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold">Manage Orders</h1>

    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <table class="w-full table-auto">
            <thead class="bg-slate-700">
                <tr>
                    <th class="px-4 py-2 text-left text-sm text-gray-300">ID</th>
                    <th class="px-4 py-2 text-left text-sm text-gray-300">Customer</th>
                    <th class="px-4 py-2 text-left text-sm text-gray-300">Total</th>
                    <th class="px-4 py-2 text-left text-sm text-gray-300">Status</th>
                    <th class="px-4 py-2 text-left text-sm text-gray-300">Date</th>
                    <th class="px-4 py-2 text-left text-sm text-gray-300">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @foreach($orders as $order)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-200">#{{ $order->id }}</td>
                        <td class="px-4 py-2 text-sm text-gray-200">{{ $order->user->name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-200">${{ number_format($order->total_amount,2) }}</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-medium
                                @if($order->status==='pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status==='processing') bg-blue-100 text-blue-800
                                @elseif($order->status==='completed') bg-green-100 text-green-800
                                @elseif($order->status==='cancelled') bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-200">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-2 text-sm">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-400 hover:text-blue-300">View</a>
                            @if($order->status === 'pending')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="ml-2 text-green-400 hover:text-green-300">Approve</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

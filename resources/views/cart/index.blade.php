@extends('layouts.app')

@section('title', 'Shopping Cart - PageTurner')

@section('content')

@if($books->isEmpty())
    <div class="text-center py-16">
        <h2 class="text-2xl font-light text-white mb-4">Your cart is empty</h2>
        <p class="text-gray-400 mb-8">Add some books to get started!</p>
        <a href="{{ route('books.index') }}" class="bg-primary hover:bg-secondary text-white py-3 px-8 rounded-lg transition-colors duration-200 font-medium">
            Browse Books
        </a>
    </div>
@else
    <div class="space-y-6">
        <h1 class="text-3xl font-light text-white">Shopping Cart</h1>

        <div class="bg-surface-light rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                @foreach($books as $book)
                    <div class="flex items-center space-x-4 py-4 border-b border-gray-200 last:border-b-0">
                        <div class="flex-shrink-0">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-20 w-16 object-cover rounded">
                            @else
                                <div class="h-20 w-16 bg-gray-200 rounded flex items-center justify-center">
                                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900">{{ $book->title }}</h3>
                            <p class="text-gray-600">by {{ $book->author }}</p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <form action="{{ route('cart.update', $book) }}" method="POST" class="flex items-center space-x-2">
                                @csrf
                                @method('PATCH')
                                <label for="quantity-{{ $book->id }}" class="text-sm text-gray-600">Qty:</label>
                                <input type="number" id="quantity-{{ $book->id }}" name="quantity" value="{{ $book->quantity }}" min="1" class="w-16 border-gray-300 rounded px-2 py-1 text-black text-center">
                                <button type="submit" class="text-primary hover:text-secondary">Update</button>
                            </form>

                            <span class="text-lg font-semibold text-primary">${{ number_format($book->price * $book->quantity, 2) }}</span>

                            <form action="{{ route('cart.remove', $book) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-between items-center">
            <div class="text-xl font-semibold text-white">
                Total: ${{ number_format($books->sum(fn($book) => $book->price * $book->quantity), 2) }}
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400 mb-2">Complete checkout to create an order</p>
                <a href="{{ route('cart.checkout') }}" class="bg-accent hover:bg-secondary text-white py-3 px-6 rounded-lg transition-colors duration-200 font-medium shadow-lg">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
@endif

@endsection
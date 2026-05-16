@extends('layouts.app')
@section('title', 'Edit Book - PageTurner')

@section('header')
<h1 class="text-3xl font-bold text-gray-900">Edit Book</h1>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-surface-light rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-medium text-gray-900 mb-2">Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary @error('title') border-red-500 @enderror"
                    required>
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Author --}}
            <div>
                <label for="author" class="block text-sm font-medium text-gray-900 mb-2">Author *</label>
                <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                    required>
            </div>

            {{-- Category --}}
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-900 mb-2">Category *</label>
                <select name="category_id" id="category_id"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 focus:ring-primary focus:border-primary"
                    required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ISBN & Price --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="isbn" class="block text-sm font-medium text-gray-900 mb-2">ISBN *</label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                        class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                        required>
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-900 mb-2">Price ($) *</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $book->price) }}"
                        class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                        required>
                </div>
            </div>

            {{-- Stock Quantity --}}
            <div>
                <label for="stock_quantity" class="block text-sm font-medium text-gray-900 mb-2">Stock Quantity *</label>
                <input type="number" name="stock_quantity" id="stock_quantity"
                    value="{{ old('stock_quantity', $book->stock_quantity) }}"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                    required>
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-900 mb-2">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary">{{ old('description', $book->description) }}</textarea>
            </div>

            {{-- Cover Image --}}
            <div>
                <label for="cover_image" class="block text-sm font-medium text-gray-900 mb-2">Cover Image</label>
                
                @if($book->cover_image)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Current Image:</p>
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-32 w-24 object-cover rounded-lg shadow">
                    </div>
                @endif

                <input type="file" name="cover_image" id="cover_image" accept="image/*"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 focus:ring-primary focus:border-primary">
                <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
            </div>

            {{-- Actions --}}
            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-secondary text-white py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
                    Update Book
                </button>
                <a href="{{ route('books.show', $book) }}"
                    class="flex-1 text-center bg-gray-300 hover:bg-gray-400 text-gray-900 py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

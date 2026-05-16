@extends('layouts.app')
@section('title', 'Add New Book - PageTurner')

@section('content')

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-light text-white">Add New Book</h1>
        <a href="{{ route('books.index') }}" class="text-primary hover:text-secondary font-medium">← Back to Books</a>
    </div>

    <div class="bg-surface-light rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-medium text-gray-900 mb-2">Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary @error('title') border-red-500 @enderror"
                    required>
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Author --}}
            <div>
                <label for="author" class="block text-sm font-medium text-gray-900 mb-2">Author *</label>
                <input type="text" name="author" id="author" value="{{ old('author') }}"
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
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ISBN & Price --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="isbn" class="block text-sm font-medium text-gray-900 mb-2">ISBN *</label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}"
                        class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                        required>
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-900 mb-2">Price ($) *</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}"
                        class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                        required>
                </div>
            </div>

            {{-- Stock Quantity --}}
            <div>
                <label for="stock_quantity" class="block text-sm font-medium text-gray-900 mb-2">Stock Quantity *</label>
                <input type="number" name="stock_quantity" id="stock_quantity"
                    value="{{ old('stock_quantity', 0) }}"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary"
                    required>
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-900 mb-2">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary">{{ old('description') }}</textarea>
            </div>

            {{-- Cover Image --}}
            <div>
                <label for="cover_image" class="block text-sm font-medium text-gray-900 mb-2">Cover Image</label>
                <input type="file" name="cover_image" id="cover_image" accept="image/*"
                    class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 focus:ring-primary focus:border-primary">
                <p class="text-xs text-gray-500 mt-1">Recommended: JPG or PNG, max 2MB</p>
            </div>

            {{-- Actions --}}
            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-secondary text-white py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
                    Add Book
                </button>
                <a href="{{ route('books.index') }}"
                    class="flex-1 text-center bg-gray-300 hover:bg-gray-400 text-gray-900 py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
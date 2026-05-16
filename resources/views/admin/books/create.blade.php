@extends('layouts.admin')

@section('title', 'Create Book')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Add New Book</h1>
        <a href="{{ route('admin.books.index') }}" class="text-gray-400 hover:text-white">← Back</a>
    </div>

    <!-- Form Card -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-300 mb-2">Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 @error('title') border-red-500 @enderror"
                        required>
                    @error('title')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div>
                    <label for="author" class="block text-sm font-semibold text-gray-300 mb-2">Author *</label>
                    <input type="text" name="author" id="author" value="{{ old('author') }}"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500"
                        required>
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-gray-300 mb-2">Category *</label>
                    <select name="category_id" id="category_id"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500"
                        required>
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- ISBN & Price -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="isbn" class="block text-sm font-semibold text-gray-300 mb-2">ISBN *</label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}"
                            class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500"
                            required>
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-300 mb-2">Price ($) *</label>
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}"
                            class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500"
                            required>
                    </div>
                </div>

                <!-- Stock Quantity -->
                <div>
                    <label for="stock" class="block text-sm font-semibold text-gray-300 mb-2">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" id="stock"
                        value="{{ old('stock_quantity', 0) }}"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500"
                        required>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-300 mb-2">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500">{{ old('description') }}</textarea>
                </div>

                <!-- Cover Image -->
                <div>
                    <label for="cover_image" class="block text-sm font-semibold text-gray-300 mb-2">Cover Image</label>
                    <input type="file" name="cover_image" id="cover_image" accept="image/*"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-gray-400 focus:outline-none focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Recommended: JPG or PNG, max 2MB</p>
                </div>

                <!-- Actions -->
                <div class="flex gap-4 pt-4 border-t border-slate-700">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-semibold transition">
                        Add Book
                    </button>
                    <a href="{{ route('admin.books.index') }}"
                        class="flex-1 text-center bg-slate-700 hover:bg-slate-600 text-gray-300 py-2 px-4 rounded-lg font-semibold transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

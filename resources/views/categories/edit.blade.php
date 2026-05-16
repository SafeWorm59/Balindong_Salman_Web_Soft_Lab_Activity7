@extends('layouts.app')

@section('title', 'Edit Category - PageTurner')

@section('content')

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-light text-white">Edit Category</h1>
        <a href="{{ route('categories.index') }}" class="text-primary hover:text-secondary font-medium">← Back to Categories</a>
    </div>

    <div class="bg-surface-light rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-900 mb-2">Category Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary" placeholder="Enter category name..." required>
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-900 mb-2">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 placeholder-gray-400 focus:ring-primary focus:border-primary" placeholder="Enter category description...">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-secondary text-white py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
                    Update Category
                </button>
                <a href="{{ route('categories.index') }}" class="flex-1 text-center bg-gray-300 hover:bg-gray-400 text-gray-900 py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

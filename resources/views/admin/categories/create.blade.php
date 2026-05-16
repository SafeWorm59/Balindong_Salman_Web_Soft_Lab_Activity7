@extends('layouts.admin')

@section('title', 'Create Category')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Add New Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="text-gray-400 hover:text-white">← Back</a>
    </div>

    <!-- Form Card -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-300 mb-2">Category Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror"
                        placeholder="e.g., Fantasy, Mystery, Science Fiction"
                        required>
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-300 mb-2">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full bg-slate-700 border border-slate-600 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500"
                        placeholder="Add a description for this category (optional)">{{ old('description') }}</textarea>
                </div>

                <!-- Actions -->
                <div class="flex gap-4 pt-4 border-t border-slate-700">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-semibold transition">
                        Create Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                        class="flex-1 text-center bg-slate-700 hover:bg-slate-600 text-gray-300 py-2 px-4 rounded-lg font-semibold transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

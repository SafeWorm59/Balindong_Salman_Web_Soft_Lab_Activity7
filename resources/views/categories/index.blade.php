@extends('layouts.app')

@section('title', 'Categories - PageTurner')

@section('content')

<div class="space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-light text-white">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-primary hover:bg-secondary text-white py-3 px-6 rounded-lg transition-colors duration-200 font-medium">
            + Create Category
        </a>
    </div>

    @if($categories->isEmpty())
        <div class="bg-surface-light rounded-xl shadow-lg p-8 text-center">
            <p class="text-gray-600 text-lg">No categories found.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($categories as $category)
                <div class="bg-surface-light rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <a href="{{ route('categories.show', $category) }}" class="text-xl font-medium text-gray-900 hover:text-primary transition-colors">
                                {{ $category->name }}
                            </a>
                            @if($category->description)
                                <p class="text-gray-600 text-sm mt-2">{{ $category->description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-4 ml-4">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold bg-primary text-white">
                                {{ $category->books_count }} {{ $category->books_count === 1 ? 'book' : 'books' }}
                            </span>
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-primary hover:text-secondary font-medium transition-colors">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center">
            {{ $categories->links() }}
        </div>
    @endif
</div>

@endsection

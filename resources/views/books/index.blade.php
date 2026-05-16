@extends('layouts.app')

@section('title', 'All Books - PageTurner')

@section('content')

<div class="space-y-12">
    {{-- Search and Filter --}}
    <div class="glass-card p-6 lg:p-12 rounded-3xl mb-12">
        <form action="{{ route('books.index') }}" method="GET" class="flex flex-col sm:flex-row gap-6 max-w-4xl mx-auto">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search books, authors..." class="glass-input text-slate-900">
            </div>

            <div class="sm:w-64">
                <select name="category" class="glass-input text-slate-900">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="glass-button px-10 py-3 text-lg shadow-xl">
                Search
            </button>
        </form>
    </div>

    {{-- Books Grid --}}
    @if($books->count() > 0)
        <div class="space-y-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center pt-8">
                {{ $books->withQueryString()->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-16">
            <p class="text-gray-400 text-lg">No books found matching your criteria.</p>
        </div>
    @endif
</div>

@endsection
@extends('layouts.app')
@section('title', 'PageTurner - Online Bookstore')
@section('content')

{{-- Hero Section --}}
<div class="glass-card p-12 text-center rounded-3xl mb-16">
    <h1 class="text-5xl font-light text-slate-900 mb-6 drop-shadow-lg animate-bounce-subtle">Welcome to PageTurner</h1>
    <p class="text-xl text-slate-700 mb-10 max-w-3xl mx-auto leading-relaxed">
        Discover your next favorite book from our curated collection of modern classics.
    </p>
    <a href="{{ route('books.index') }}" class="glass-button text-lg px-10 py-4 shadow-2xl">
        Browse Books →
    </a>
</div>

{{-- Categories Section --}}
<section class="mb-16">
    <div class="glass-card p-8 rounded-3xl mb-16">
        <h2 class="text-3xl font-light mb-8 text-slate-900 text-center drop-shadow-lg">Browse by Category</h2>
        <div class="flex flex-wrap gap-4 justify-center">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="glass-button px-6 py-3 text-sm shadow-xl hover:iphone-glow">
                    {{ $category->name }}
                    <span class="ml-2 text-xs opacity-75">({{ $category->books_count }})</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured Books Section --}}
<section>
    <h2 class="text-2xl font-light mb-8 text-white text-center">Featured Books</h2>

    @forelse($featuredBooks as $book)
        @if($loop->first)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @endif

        <x-book-card :book="$book" />

        @if($loop->last)
            </div>
        @endif
    @empty
        <div class="text-center py-12">
            <p class="text-gray-400">No books available at the moment. Check back soon!</p>
        </div>
    @endforelse
</section>

@endsection
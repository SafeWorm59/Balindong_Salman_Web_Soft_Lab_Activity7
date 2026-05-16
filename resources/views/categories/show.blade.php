@extends('layouts.app')

@section('title', $category->name)

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
@endsection

@section('content')

@if($books->isEmpty())
    <x-alert type="info">
        No books found for this category.
    </x-alert>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($books as $book)
            <x-book-card :book="$book" />
        @endforeach
    </div>

    <div class="mt-8">
        {{ $books->withQueryString()->links() }}
    </div>
@endif

@endsection

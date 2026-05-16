@extends('layouts.admin')

@section('title', 'Manage Books')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Manage Books</h1>
        <a href="{{ route('admin.books.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
            + Add New Book
        </a>
    </div>

    <!-- Books Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Cover</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Author</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($books as $book)
                        <tr class="hover:bg-slate-700">
                            <td class="px-6 py-4">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-10 w-8 object-cover rounded">
                                @else
                                    <div class="h-10 w-8 bg-slate-600 rounded flex items-center justify-center">📚</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium">{{ $book->title }}</td>
                            <td class="px-6 py-4">{{ $book->author }}</td>
                            <td class="px-6 py-4">{{ $book->category->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">${{ number_format($book->price, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                    @if($book->stock > 10) bg-green-900 text-green-200
                                    @elseif($book->stock > 0) bg-yellow-900 text-yellow-200
                                    @else bg-red-900 text-red-200 @endif">
                                    {{ $book->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <span class="text-yellow-400">★</span>
                                    <span class="ml-1">{{ number_format($book->average_rating ?? 0, 1) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route('admin.books.edit', $book) }}" class="text-blue-400 hover:text-blue-300 text-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline" onsubmit="return confirm('Delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-400">
                                No books found. <a href="{{ route('admin.books.create') }}" class="text-blue-400 hover:text-blue-300">Create one now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($books->hasPages())
        <div class="mt-6">
            {{ $books->links() }}
        </div>
    @endif
</div>
@endsection

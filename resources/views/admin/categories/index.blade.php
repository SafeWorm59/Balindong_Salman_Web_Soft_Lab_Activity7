@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Manage Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
            + Add New Category
        </a>
    </div>

    <!-- Categories Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Books Count</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-700">
                            <td class="px-6 py-4 font-medium">🏷️ {{ $category->name }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ Str::limit($category->description, 50) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-900 text-blue-200">
                                    {{ $category->books_count }} books
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $category->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-400 hover:text-blue-300 text-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                No categories found. <a href="{{ route('admin.categories.create') }}" class="text-blue-400 hover:text-blue-300">Create one now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="mt-6">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection

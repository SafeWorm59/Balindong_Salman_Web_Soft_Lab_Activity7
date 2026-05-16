<?php

namespace App\Repositories;

use App\Models\Book;
use Illuminate\Support\Facades\Request;

class BookRepository
{
    /**
     * Get active books for catalog listing with optimizations.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getActiveCatalog(int $perPage = 100)
    {
        return Book::select([
            'books.id',
            'books.isbn',
            'books.title',
            'books.author',
            'books.price',
            'books.stock_quantity',
            'books.published_at',
            'books.category_id'
        ])
        ->with(['category:id,name,slug'])
        ->where('is_active', true)
        ->orderBy('published_at', 'desc')
        ->orderBy('id', 'desc') // Secondary sort for stable pagination
        ->cursorPaginate($perPage);
    }

    /**
     * Get a book by ISBN with caching (to be implemented in cache service).
     * This method is a placeholder for the actual implementation which would use cache.
     *
     * @param string $isbn
     * @return \App\Models\Book|null
     */
    public function getByIsbn(string $isbn)
    {
        return Book::where('isbn', $isbn)->first();
    }

    /**
     * Get books by category with pagination.
     *
     * @param int $categoryId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getByCategory(int $categoryId, int $perPage = 100)
    {
        return Book::select([
            'books.id',
            'books.isbn',
            'books.title',
            'books.author',
            'books.price',
            'books.stock_quantity',
            'books.published_at'
        ])
        ->with(['category:id,name,slug'])
        ->where('category_id', $categoryId)
        ->where('is_active', true)
        ->orderBy('published_at', 'desc')
        ->orderBy('id', 'desc')
        ->cursorPaginate($perPage);
    }
}
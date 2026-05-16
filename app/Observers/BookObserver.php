<?php

namespace App\Observers;

use App\Models\Book;
use App\Services\BookCacheService;

class BookObserver
{
    /**
     * Handle the Book "saved" event.
     */
    public function saved(Book $book): void
    {
        // Invalidate the catalog cache (since a book might have been added/updated)
        app(BookCacheService::class)->invalidateCatalog();

        // Invalidate the specific ISBN cache
        app(BookCacheService::class)->invalidateIsbn($book->isbn);

        // Invalidate the category cache for this book's category
        app(BookCacheService::class)->invalidateCategory($book->category_id);
    }

    /**
     * Handle the Book "deleted" event.
     */
    public function deleted(Book $book): void
    {
        // Invalidate the catalog cache (since a book was removed)
        app(BookCacheService::class)->invalidateCatalog();

        // Invalidate the specific ISBN cache
        app(BookCacheService::class)->invalidateIsbn($book->isbn);

        // Invalidate the category cache for this book's category
        app(BookCacheService::class)->invalidateCategory($book->category_id);
    }
}
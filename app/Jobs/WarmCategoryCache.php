<?php

namespace App\Jobs;

use App\Models\Book;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class WarmCategoryCache implements ShouldQueue
{
    use Queueable;

    /**
     * The category ID to warm cache for.
     */
    public int $categoryId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $categoryId)
    {
        $this->categoryId = $categoryId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $books = Book::select(['id', 'title', 'author', 'price', 'stock_quantity'])
            ->where('category_id', $this->categoryId)
            ->where('is_active', true)
            ->orderBy('published_at', 'desc')
            ->limit(1000)
            ->get();

        Cache::tags(["category:{$this->categoryId}"])
            ->put("category:{$this->categoryId}:popular", $books, 7200);
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;

class ClearBookCovers extends Command
{
    protected $signature = 'books:clear-covers';
    protected $description = 'Clear all book covers from the database';

    public function handle()
    {
        $count = Book::query()->update(['cover_image' => null]);
        $this->info("Cleared covers for {$count} books!");
    }
}

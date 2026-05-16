<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BenchmarkBookQueries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:benchmark-book-queries {--iterations=100 : Number of iterations for each benchmark} {--warmup=10 : Number of warmup iterations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Benchmark book queries for performance validation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $iterations = $this->option('iterations');
        $warmup = $this->option('warmup');

        $this->info('Starting book query benchmarks...');
        $this->info("Iterations: {$iterations}, Warmup: {$warmup}");

        // Get a valid ISBN and category ID for testing
        $sampleBook = Book::select('isbn', 'category_id')->first();
        if (!$sampleBook) {
            $this->error('No books found in database. Please run the seeder first.');
            return 1;
        }

        $isbn = $sampleBook->isbn;
        $categoryId = $sampleBook->category_id;

        // Define benchmarks
        $benchmarks = [
            'Catalog Listing (100 records/page)' => function () use ($isbn, $categoryId) {
                return Book::select([
                    'books.id', 'books.isbn', 'books.title', 'books.author',
                    'books.price', 'books.stock_quantity', 'books.published_at',
                    'books.category_id'
                ])
                ->with(['category:id,name,slug'])
                ->where('is_active', true)
                ->orderBy('published_at', 'desc')
                ->orderBy('id', 'desc')
                ->cursorPaginate(100)
                ->getCollection(); // Get the collection of current page
            },
            'ISBN Lookup (exact match)' => function () use ($isbn) {
                return Book::where('isbn', $isbn)->first();
            },
            'Category Filter (100K+ results)' => function () use ($categoryId) {
                return Book::select([
                    'books.id', 'books.isbn', 'books.title', 'books.author',
                    'books.price', 'books.stock_quantity', 'books.published_at'
                ])
                ->with(['category:id,name,slug'])
                ->where('category_id', $categoryId)
                ->where('is_active', true)
                ->orderBy('published_at', 'desc')
                ->orderBy('id', 'desc')
                ->limit(100)
                ->get();
            },
        ];

        // Only add full-text search benchmark if using MySQL (since SQLite doesn't support MATCH AGAINST)
        if (DB::getDriverName() === 'mysql') {
            $benchmarks['Full-Text Search (1M records)'] = function () use ($categoryId) {
                // Use a common search term that likely exists in many books
                $searchTerm = 'the';
                return Book::whereRaw("MATCH(title, description) AGAINST(? IN NATURAL LANGUAGE MODE)", [$searchTerm])
                    ->limit(100)
                    ->get();
            };
        }

        $allPassed = true;

        foreach ($benchmarks as $name => $queryFn) {
            $this->info("\nBenchmarking: {$name}");

            // Warmup runs
            for ($i = 0; $i < $warmup; $i++) {
                $queryFn();
            }

            // Actual benchmark runs
            $times = [];
            for ($i = 0; $i < $iterations; $i++) {
                $start = microtime(true);
                $queryFn();
                $end = microtime(true);
                $times[] = ($end - $start) * 1000; // Convert to milliseconds
            }

            // Calculate statistics
            $avg = array_sum($times) / count($times);
            $min = min($times);
            $max = max($times);
            $total = array_sum($times);

            // Output results
            $this->line("  Average: " . number_format($avg, 2) . " ms");
            $this->line("  Min: " . number_format($min, 2) . " ms");
            $this->line("  Max: " . number_format($max, 2) . " ms");
            $this->line("  Total: " . number_format($total, 2) . " ms");

            // Check against targets (from activity requirements)
            $target = null;
            $passed = true;
            switch ($name) {
                case 'Catalog Listing (100 records/page)':
                    $target = 100; // < 100 ms
                    if ($avg >= $target) {
                        $passed = false;
                        $this->error("  FAILED: Average " . number_format($avg, 2) . " ms >= target {$target} ms");
                    } else {
                        $this->info("  PASSED: Average " . number_format($avg, 2) . " ms < target {$target} ms");
                    }
                    break;
                case 'ISBN Lookup (exact match)':
                    $target = 50; // < 50 ms
                    if ($avg >= $target) {
                        $passed = false;
                        $this->error("  FAILED: Average " . number_format($avg, 2) . " ms >= target {$target} ms");
                    } else {
                        $this->info("  PASSED: Average " . number_format($avg, 2) . " ms < target {$target} ms");
                    }
                    break;
                case 'Category Filter (100K+ results)':
                    $target = 150; // < 150 ms
                    if ($avg >= $target) {
                        $passed = false;
                        $this->error("  FAILED: Average " . number_format($avg, 2) . " ms >= target {$target} ms");
                    } else {
                        $this->info("  PASSED: Average " . number_format($avg, 2) . " ms < target {$target} ms");
                    }
                    break;
                case 'Full-Text Search (1M records)':
                    $target = 300; // < 300 ms
                    if ($avg >= $target) {
                        $passed = false;
                        $this->error("  FAILED: Average " . number_format($avg, 2) . " ms >= target {$target} ms");
                    } else {
                        $this->info("  PASSED: Average " . number_format($avg, 2) . " ms < target {$target} ms");
                    }
                    break;
                default:
                    $this->info("  No target defined for this benchmark.");
                    break;
            }

            if (!$passed) {
                $allPassed = false;
            }
        }

        $this->info("\nOverall result: " . ($allPassed ? 'PASSED' : 'FAILED'));

        return $allPassed ? 0 : 1;
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Book;

class MassBookSeeder extends Seeder
{
    // For production use with 1M records
    private const CHUNK_SIZE = 5000; // Optimal for MySQL / PostgreSQL
    private const TOTAL_RECORDS = 1000000;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inserted = 0;
        $startTime = microtime(true);

        while ($inserted < self::TOTAL_RECORDS) {
            $batchSize = min(self::CHUNK_SIZE, self::TOTAL_RECORDS - $inserted);
            
            // Generate batch using make() — does NOT persist models
            $books = Book::factory()->count($batchSize)->make()->toArray();
            
            // Raw batch insert for maximum throughput
            DB::table('books')->insert($books);
            
            $inserted += $batchSize;

            // Progress reporting every 50,000 records
            if ($inserted % 50000 === 0) {
                $elapsed = microtime(true) - $startTime;
                $rate = $inserted / $elapsed;
                $eta = (self::TOTAL_RECORDS - $inserted) / $rate;
                echo sprintf('Inserted %d/%d records (%d rec/sec, ETA: %ds)' . PHP_EOL, $inserted, self::TOTAL_RECORDS, (int)$rate, (int)$eta);
            }

            // Force garbage collection every 10 chunks
            if ($inserted % (self::CHUNK_SIZE * 10) === 0) {
                unset($books);
                gc_collect_cycles();
            }
        }

        $totalTime = microtime(true) - $startTime;
        echo sprintf('Seeding completed: %d records in %.2fs' . PHP_EOL, $inserted, $totalTime);
    }
}
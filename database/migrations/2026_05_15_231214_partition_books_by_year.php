<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Partitioning is only supported in MySQL. For SQLite, we skip this migration.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // If there's a leftover books_new table from a previous failed run, drop it
        if (Schema::hasTable('books_new')) {
            Schema::dropIfExists('books_new');
        }

        // Step 1: Ensure published_at is not null for existing rows (set a default if null)
        DB::table('books')
            ->whereNull('published_at')
            ->update(['published_at' => now()->subYears(2)]);

        // Step 2: Create a new table with the same structure
        Schema::create('books_new', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity')->default(0);
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->dateTime('published_at');
            $table->enum('format', ['hardcover', 'paperback', 'ebook', 'audiobook'])->default('paperback');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Step 3: Apply partitioning to the new table
        DB::statement("ALTER TABLE books_new PARTITION BY RANGE (YEAR(published_at)) (
            PARTITION p_old VALUES LESS THAN (2000),
            PARTITION p2000 VALUES LESS THAN (2005),
            PARTITION p2005 VALUES LESS THAN (2010),
            PARTITION p2010 VALUES LESS THAN (2015),
            PARTITION p2015 VALUES LESS THAN (2020),
            PARTITION p2020 VALUES LESS THAN (2025),
            PARTITION p_future VALUES LESS THAN MAXVALUE
        )");

        // Step 4: Copy data from the old table to the new partitioned table
        DB::table('books_new')->insert(
            DB::table('books')->select(
                'id', 'category_id', 'title', 'author', 'isbn', 'price', 'stock_quantity',
                'description', 'cover_image', 'published_at', 'format', 'is_active',
                'created_at', 'updated_at'
            )->get()->toArray()
        );

        // Step 5: Drop the old table and rename the new one
        Schema::dropIfExists('books');
        DB::table('books_new')->rename('books');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Partitioning is only supported in MySQL. For SQLite, we skip this migration.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Note: Rolling back partitioning is complex and may involve data loss.
        // For the purpose of this lab, we will simply drop the partitioned table
        // and recreate the original table structure (without partitioning).
        // However, we cannot recover the original partitioning state easily.
        // We'll assume that in a real scenario, we would have a backup.

        // Drop the partitioned table
        Schema::dropIfExists('books');

        // Recreate the original books table (as it was before partitioning)
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity')->default(0);
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->dateTime('published_at')->nullable(); // Original was nullable
            $table->enum('format', ['hardcover', 'paperback', 'ebook', 'audiobook'])->default('paperback');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Note: We cannot restore the data because we dropped the partitioned table.
        // In a real rollback, we would need to have preserved the data.
        // This is a limitation of the demo migration.
    }
};

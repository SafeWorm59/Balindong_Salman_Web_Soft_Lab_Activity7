<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mv_bestseller_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->integer('total_books');
            $table->decimal('avg_price', 10, 2);
            $table->integer('total_inventory');
            $table->integer('bestseller_count');
            $table->dateTime('latest_publication');
            $table->timestamps();
        });

        // Note: This is a regular table that we will treat as a materialized view.
        // We will refresh it via a scheduled command.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mv_bestseller_stats');
    }
};

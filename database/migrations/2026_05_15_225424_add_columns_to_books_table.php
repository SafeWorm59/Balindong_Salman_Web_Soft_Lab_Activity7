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
        Schema::table('books', function (Blueprint $table) {
            $table->dateTime('published_at')->nullable()->after('author');
            $table->enum('format', ['hardcover', 'paperback', 'ebook', 'audiobook'])->default('paperback')->after('published_at');
            $table->boolean('is_active')->default(true)->after('format');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['published_at', 'format', 'is_active']);
        });
    }
};

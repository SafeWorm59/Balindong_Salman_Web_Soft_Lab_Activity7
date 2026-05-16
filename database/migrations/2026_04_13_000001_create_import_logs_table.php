<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('filename');
            $table->string('type'); // 'books', 'users', etc.
            $table->integer('total_rows');
            $table->integer('success_rows');
            $table->integer('failed_rows');
            $table->json('errors')->nullable();
            $table->string('status')->default('pending'); // pending, processing, completed, failed
            $table->string('job_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_logs');
    }
};
?>


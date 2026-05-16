<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_monitoring', function (Blueprint $table) {
            $table->id();
            $table->string('backup_name');
            $table->string('status'); // success, failed
            $table->bigInteger('size')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('finished_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_monitoring');
    }
};
?>


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('command');
            $table->string('status'); // success, failed, running
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->text('output')->nullable();
            $table->integer('exit_code')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('finished_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_tasks');
    }
};
?>


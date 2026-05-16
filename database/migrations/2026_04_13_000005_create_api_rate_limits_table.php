<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_rate_limits', function (Blueprint $table) {
            $table->id();
            $table->string('key'); // user_id or IP
            $table->string('endpoint');
            $table->unsignedInteger('hits');
            $table->timestamp('expires_at');
            $table->timestamps();
            $table->index(['key', 'endpoint']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_rate_limits');
    }
};
?>


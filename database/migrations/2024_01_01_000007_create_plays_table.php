<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('song_id')->constrained()->onDelete('cascade');
            $table->timestamp('played_at')->useCurrent();
            $table->integer('duration_played')->default(0); // in seconds
            $table->timestamps();

            $table->index(['user_id', 'played_at']);
            $table->index(['song_id', 'played_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plays');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('duration'); // in seconds
            $table->string('file_path');
            $table->string('preview_url')->nullable();
            $table->integer('track_number')->nullable();
            $table->integer('plays_count')->default(0);
            $table->string('genre')->nullable();
            $table->boolean('explicit')->default(false);
            $table->foreignId('artist_id')->constrained()->onDelete('cascade');
            $table->foreignId('album_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->index(['artist_id', 'album_id']);
            $table->index(['genre', 'plays_count']);
            $table->index('plays_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};

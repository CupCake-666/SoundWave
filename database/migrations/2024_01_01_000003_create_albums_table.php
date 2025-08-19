<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->date('release_date');
            $table->string('genre')->nullable();
            $table->integer('total_tracks')->default(0);
            $table->foreignId('artist_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->index(['artist_id', 'release_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};

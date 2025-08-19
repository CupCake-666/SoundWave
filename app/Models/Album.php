<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'release_date',
        'artist_id',
        'genre',
        'total_tracks',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class)->orderBy('track_number');
    }

    public function getTotalDurationAttribute(): int
    {
        return $this->songs->sum('duration');
    }

    public function getFormattedDurationAttribute(): string
    {
        $minutes = floor($this->total_duration / 60);
        $seconds = $this->total_duration % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }
}

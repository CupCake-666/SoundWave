<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'cover_image',
        'is_public',
        'is_featured',
        'user_id',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'playlist_songs')
            ->withPivot('added_at')
            ->withTimestamps()
            ->orderBy('playlist_songs.created_at');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'playlist_followers', 'playlist_id', 'user_id')
            ->withTimestamps();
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

    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('user_id', $user->id)->exists();
    }
}

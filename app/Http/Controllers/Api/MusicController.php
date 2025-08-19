<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Play;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function trackPlay(Request $request)
    {
        $request->validate([
            'song_id' => 'required|exists:songs,id',
            'duration_played' => 'integer|min:0',
        ]);

        $song = Song::findOrFail($request->song_id);
        
        // Create play record
        Play::create([
            'user_id' => auth()->id(),
            'song_id' => $song->id,
            'played_at' => now(),
            'duration_played' => $request->duration_played ?? 0,
        ]);

        // Increment play count
        $song->increment('plays_count');

        return response()->json(['success' => true]);
    }

    public function toggleLike(Request $request, Song $song)
    {
        $user = auth()->user();
        
        if ($user->likedSongs()->where('song_id', $song->id)->exists()) {
            $user->likedSongs()->detach($song->id);
            $liked = false;
        } else {
            $user->likedSongs()->attach($song->id);
            $liked = true;
        }

        return response()->json(['liked' => $liked]);
    }
}

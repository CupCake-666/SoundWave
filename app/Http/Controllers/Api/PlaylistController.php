<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function addSong(Request $request)
    {
        $playlist = Playlist::findOrFail($request->playlist_id);
        $song = Song::findOrFail($request->song_id);
        
        $playlist->songs()->attach($song->id);
        
        return response()->json(['success' => true]);
    }

    public function removeSong(Request $request)
    {
        $playlist = Playlist::findOrFail($request->playlist_id);
        $song = Song::findOrFail($request->song_id);
        
        $playlist->songs()->detach($song->id);
        
        return response()->json(['success' => true]);
    }

    public function reorderSongs(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|integer',
            'songs' => 'required|array',
            'songs.*' => 'integer'
        ]);
        
        $playlist = Playlist::findOrFail($request->playlist_id);
        
        foreach ($request->songs as $index => $songId) {
            $playlist->songs()->updateExistingPivot($songId, ['order' => $index + 1]);
        }
        
        return response()->json(['success' => true]);
    }
}

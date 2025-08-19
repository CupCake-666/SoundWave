<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Artist;
use App\Models\Playlist;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function followArtist(Request $request)
    {
        $user = auth()->user();
        $artist = User::findOrFail($request->artist_id);
        
        $user->followedArtists()->attach($artist->id);
        
        return response()->json(['success' => true]);
    }

    public function unfollowArtist(Request $request)
    {
        $user = auth()->user();
        $artist = User::findOrFail($request->artist_id);
        
        $user->followedArtists()->detach($artist->id);
        
        return response()->json(['success' => true]);
    }

    public function followPlaylist(Request $request)
    {
        $user = auth()->user();
        $playlist = Playlist::findOrFail($request->playlist_id);
        
        $user->followedPlaylists()->attach($playlist->id);
        
        return response()->json(['success' => true]);
    }

    public function unfollowPlaylist(Request $request)
    {
        $user = auth()->user();
        $playlist = Playlist::findOrFail($request->playlist_id);
        
        $user->followedPlaylists()->detach($playlist->id);
        
        return response()->json(['success' => true]);
    }
}

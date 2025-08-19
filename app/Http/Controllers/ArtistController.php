<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Song;
use App\Models\Album;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = User::where('is_artist', true)->get();
        return view('artists.index', compact('artists'));
    }

    public function show(User $artist)
    {
        $songs = $artist->songs()->with('album')->get();
        $albums = $artist->albums()->get();
        return view('artists.show', compact('artist', 'songs', 'albums'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $songs = $user->songs()->count();
        $albums = $user->albums()->count();
        $totalPlays = $user->songs()->sum('plays_count');
        
        return view('artist.dashboard', compact('songs', 'albums', 'totalPlays'));
    }

    public function songs()
    {
        $user = auth()->user();
        $songs = $user->songs()->with('album')->get();
        return view('artist.songs', compact('songs'));
    }

    public function albums()
    {
        $user = auth()->user();
        $albums = $user->albums()->with('songs')->get();
        return view('artist.albums', compact('albums'));
    }

    public function analytics()
    {
        $user = auth()->user();
        $songs = $user->songs()->with('plays')->get();
        $totalPlays = $songs->sum('plays_count');
        $monthlyPlays = $user->songs()->whereMonth('created_at', now()->month)->sum('plays_count');
        
        return view('artist.analytics', compact('songs', 'totalPlays', 'monthlyPlays'));
    }

    public function apiIndex()
    {
        try {
            $artists = User::where('is_artist', true)
                ->with(['songs', 'albums'])
                ->get()
                ->map(function ($artist) {
                    return [
                        'id' => $artist->id,
                        'name' => $artist->name,
                        'email' => $artist->email,
                        'bio' => $artist->bio ?? '',
                        'image' => $artist->profile_photo_url ?? '/default-artist.jpg',
                        'followers_count' => $artist->followers()->count(),
                        'songs_count' => $artist->songs()->count(),
                        'albums_count' => $artist->albums()->count(),
                        'verified' => $artist->verified ?? false,
                        'genres' => $artist->genres ?? ['Pop'], // Default genre
                        'monthly_listeners' => rand(10000, 1000000), // Demo data
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $artists
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch artists',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

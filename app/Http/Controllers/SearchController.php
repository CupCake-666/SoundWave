<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');
        $results = [];

        if ($query && strlen($query) >= 2) {
            // Search songs
            $songs = Song::with(['artist', 'album'])
                ->where('title', 'LIKE', "%{$query}%")
                ->orWhereHas('artist', function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%");
                })
                ->take(10)
                ->get();

            // Search artists
            $artists = Artist::where('name', 'LIKE', "%{$query}%")
                ->take(10)
                ->get();

            // Search albums
            $albums = Album::with('artist')
                ->where('title', 'LIKE', "%{$query}%")
                ->take(10)
                ->get();

            // Search playlists
            $playlists = Playlist::where('is_public', true)
                ->where('name', 'LIKE', "%{$query}%")
                ->with('user')
                ->take(10)
                ->get();

            $results = [
                'songs' => $songs,
                'artists' => $artists,
                'albums' => $albums,
                'playlists' => $playlists,
            ];
        }

        if ($request->expectsJson()) {
            // For AJAX requests, return formatted results
            $formatted = [];
            
            foreach ($results['songs'] ?? [] as $song) {
                $formatted[] = [
                    'id' => $song->id,
                    'type' => 'song',
                    'title' => $song->title,
                    'subtitle' => $song->artist->name,
                    'image' => $song->album->cover_image ?? '/default-album.png',
                    'url' => route('songs.show', $song),
                ];
            }
            
            foreach ($results['artists'] ?? [] as $artist) {
                $formatted[] = [
                    'id' => $artist->id,
                    'type' => 'artist',
                    'title' => $artist->name,
                    'subtitle' => 'Artist',
                    'image' => $artist->avatar ?? '/default-artist.png',
                    'url' => route('artists.show', $artist),
                ];
            }
            
            return response()->json($formatted);
        }

        return view('search.index', compact('query', 'results'));
    }
}

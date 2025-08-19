<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Album;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function show(Song $song)
    {
        $relatedSongs = Song::where('artist_id', $song->artist_id)
                           ->where('id', '!=', $song->id)
                           ->limit(5)
                           ->get();
        
        return view('songs.show', compact('song', 'relatedSongs'));
    }

    public function byGenre($genre)
    {
        $songs = Song::where('genre', $genre)->with('artist', 'album')->get();
        return view('songs.genre', compact('songs', 'genre'));
    }

    public function create()
    {
        $user = auth()->user();
        $albums = $user->albums()->get();
        return view('songs.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        $song = Song::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'artist_id' => $user->id,
            'album_id' => $request->album_id,
            'file_path' => $request->file_path,
            'genre' => $request->genre,
        ]);

        return redirect()->route('songs.show', $song);
    }

    public function edit(Song $song)
    {
        $user = auth()->user();
        $albums = $user->albums()->get();
        return view('songs.edit', compact('song', 'albums'));
    }

    public function update(Request $request, Song $song)
    {
        $song->update($request->all());
        return redirect()->route('songs.show', $song);
    }

    public function destroy(Song $song)
    {
        $song->delete();
        return redirect()->route('artist.songs');
    }

    public function apiIndex()
    {
        try {
            $songs = Song::with(['artist', 'album'])
                ->get()
                ->map(function ($song) {
                    return [
                        'id' => $song->id,
                        'title' => $song->title,
                        'duration' => $song->duration ?? 180, // Default 3 minutes
                        'genre' => $song->genre ?? 'Pop',
                        'plays' => $song->plays_count ?? rand(1000, 100000),
                        'liked' => false, // Would check user's liked songs if authenticated
                        'audio_url' => $song->file_path ?? $this->getDemoAudioUrl($song->id),
                        'image' => $song->image_url ?? '/default-song.jpg',
                        'artist' => [
                            'id' => $song->artist->id ?? 1,
                            'name' => $song->artist->name ?? 'Unknown Artist',
                            'verified' => $song->artist->verified ?? false,
                        ],
                        'album' => [
                            'id' => $song->album->id ?? 1,
                            'title' => $song->album->title ?? 'Single',
                            'cover' => $song->album->cover_url ?? '/default-album.jpg',
                            'year' => $song->album->release_year ?? date('Y'),
                        ],
                        'created_at' => $song->created_at,
                        'updated_at' => $song->updated_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $songs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch songs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function getDemoAudioUrl($songId)
    {
        // Demo audio URLs for testing
        $demoUrls = [
            'https://codeskulptor-demos.commondatastorage.googleapis.com/descent/background%20music.ogg',
            'https://codeskulptor-demos.commondatastorage.googleapis.com/GalaxyInvaders/theme_01.mp3',
            'https://codeskulptor-demos.commondatastorage.googleapis.com/descent/Organ_drones.ogg',
            'https://codeskulptor-demos.commondatastorage.googleapis.com/pang/paza-moduless.mp3',
            'https://codeskulptor-demos.commondatastorage.googleapis.com/pang/pop.mp3',
            'https://codeskulptor-demos.commondatastorage.googleapis.com/descent/gotitem.ogg'
        ];
        
        return $demoUrls[($songId - 1) % count($demoUrls)];
    }
}

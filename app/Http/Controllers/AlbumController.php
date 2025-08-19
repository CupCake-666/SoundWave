<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with('artist')->get();
        return view('albums.index', compact('albums'));
    }

    public function show(Album $album)
    {
        $songs = $album->songs()->with('artist')->get();
        return view('albums.show', compact('album', 'songs'));
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        $album = Album::create([
            'title' => $request->title,
            'description' => $request->description,
            'artist_id' => $user->id,
            'release_date' => $request->release_date,
            'cover_image' => $request->cover_image,
        ]);

        return redirect()->route('albums.show', $album);
    }

    public function edit(Album $album)
    {
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $album->update($request->all());
        return redirect()->route('albums.show', $album);
    }

    public function destroy(Album $album)
    {
        $album->delete();
        return redirect()->route('albums.index');
    }

    public function apiIndex()
    {
        try {
            $albums = Album::with(['artist', 'songs'])
                ->get()
                ->map(function ($album) {
                    return [
                        'id' => $album->id,
                        'title' => $album->title,
                        'description' => $album->description ?? '',
                        'cover' => $album->cover_image ?? '/default-album.jpg',
                        'release_year' => $album->release_date ? date('Y', strtotime($album->release_date)) : date('Y'),
                        'songs_count' => $album->songs()->count(),
                        'duration' => $album->songs()->sum('duration') ?? 0,
                        'artist' => [
                            'id' => $album->artist->id ?? 1,
                            'name' => $album->artist->name ?? 'Unknown Artist',
                            'verified' => $album->artist->verified ?? false,
                        ],
                        'genres' => $album->songs()->pluck('genre')->unique()->values() ?? ['Pop'],
                        'created_at' => $album->created_at,
                        'updated_at' => $album->updated_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $albums
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch albums',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

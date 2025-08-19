<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::with('user')->public()->get();
        return view('playlists.index', compact('playlists'));
    }

    public function show(Playlist $playlist)
    {
        $songs = $playlist->songs()->with('artist', 'album')->get();
        return view('playlists.show', compact('playlist', 'songs'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        $playlist = Playlist::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => $user->id,
            'is_public' => $request->is_public ?? false,
        ]);

        return redirect()->route('playlists.show', $playlist);
    }

    public function edit(Playlist $playlist)
    {
        return view('playlists.edit', compact('playlist'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        $playlist->update($request->all());
        return redirect()->route('playlists.show', $playlist);
    }

    public function destroy(Playlist $playlist)
    {
        $playlist->delete();
        return redirect()->route('playlists.index');
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        $playlist->songs()->attach($request->song_id);
        return redirect()->back();
    }

    public function removeSong(Playlist $playlist, Song $song)
    {
        $playlist->songs()->detach($song->id);
        return redirect()->back();
    }
}

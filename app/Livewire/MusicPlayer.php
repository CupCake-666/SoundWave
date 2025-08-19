<?php

namespace App\Livewire;

use App\Models\Song;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Playlist;
use App\Models\Play;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MusicPlayer extends Component
{
    use WithPagination;

    public $currentSection = 'home';
    public $searchQuery = '';
    public $currentSong = null;
    public $isPlaying = false;
    public $currentTime = 0;
    public $duration = 0;
    public $volume = 70;
    public $isShuffled = false;
    public $isRepeat = false;
    public $currentPlaylist = [];
    public $currentSongIndex = 0;
    public $searchResults = [];
    public $showSearchResults = false;
    public $browseFilter = 'all';
    
    // Playlist Management
    public $showCreatePlaylistModal = false;
    public $showAddToPlaylistModal = false;
    public $selectedSongForPlaylist = null;
    public $newPlaylistName = '';
    public $newPlaylistDescription = '';
    public $newPlaylistIsPublic = false;
    public $userPlaylists = [];

    protected $listeners = [
        'playSong',
        'updateCurrentTime',
        'songEnded',
        'togglePlayPause',
        'nextSong',
        'previousSong',
        'updateVolume',
        'seekTo',
        'toggleShuffle',
        'toggleRepeat',
        'likeSong',
        'addToPlaylist',
        'createPlaylist',
        'addSongToPlaylist',
        'removeSongFromPlaylist',
        'closeModals'
    ];

    public function mount()
    {
        $this->currentSection = 'home';
        $this->loadUserPlaylists();
    }

    public function loadUserPlaylists()
    {
        if (Auth::check()) {
            $this->userPlaylists = Auth::user()->playlists()
                ->select('id', 'name', 'description', 'cover_image')
                ->get()
                ->toArray();
        }
    }

    public function updatedSearchQuery()
    {
        if (strlen($this->searchQuery) >= 2) {
            $this->searchResults = [
                'songs' => Song::with(['artist', 'album'])
                    ->where('title', 'like', '%' . $this->searchQuery . '%')
                    ->orWhereHas('artist', function($query) {
                        $query->where('name', 'like', '%' . $this->searchQuery . '%');
                    })
                    ->limit(5)
                    ->get(),
                'artists' => Artist::where('name', 'like', '%' . $this->searchQuery . '%')
                    ->limit(3)
                    ->get(),
                'albums' => Album::with('artist')
                    ->where('title', 'like', '%' . $this->searchQuery . '%')
                    ->limit(3)
                    ->get(),
                'playlists' => Playlist::where('name', 'like', '%' . $this->searchQuery . '%')
                    ->where('is_public', true)
                    ->limit(3)
                    ->get()
            ];
            $this->showSearchResults = true;
        } else {
            $this->searchResults = [];
            $this->showSearchResults = false;
        }
    }

    public function switchSection($section)
    {
        $this->currentSection = $section;
        $this->resetPage();
    }

    public function playSong($songId, $playlist = [])
    {
        $song = Song::with(['artist', 'album'])->find($songId);
        
        if (!$song) return;

        // Record play if user is authenticated
        if (Auth::check()) {
            Play::create([
                'user_id' => Auth::id(),
                'song_id' => $songId,
                'played_at' => now()
            ]);
            
            // Increment play count
            $song->increment('plays_count');
        }

        $this->currentSong = $song;
        $this->isPlaying = true;
        
        if (!empty($playlist)) {
            $this->currentPlaylist = $playlist;
            $this->currentSongIndex = array_search($songId, array_column($playlist, 'id'));
        }

        $this->dispatch('songChanged', [
            'song' => $song->toArray(),
            'isPlaying' => true
        ]);
    }

    public function togglePlayPause()
    {
        $this->isPlaying = !$this->isPlaying;
        $this->dispatch('playPauseToggled', $this->isPlaying);
    }

    public function nextSong()
    {
        if (empty($this->currentPlaylist)) return;

        if ($this->isShuffled) {
            $this->currentSongIndex = array_rand($this->currentPlaylist);
        } else {
            $this->currentSongIndex = ($this->currentSongIndex + 1) % count($this->currentPlaylist);
        }

        $nextSong = $this->currentPlaylist[$this->currentSongIndex];
        $this->playSong($nextSong['id'], $this->currentPlaylist);
    }

    public function previousSong()
    {
        if (empty($this->currentPlaylist)) return;

        if ($this->isShuffled) {
            $this->currentSongIndex = array_rand($this->currentPlaylist);
        } else {
            $this->currentSongIndex = $this->currentSongIndex === 0 
                ? count($this->currentPlaylist) - 1 
                : $this->currentSongIndex - 1;
        }

        $prevSong = $this->currentPlaylist[$this->currentSongIndex];
        $this->playSong($prevSong['id'], $this->currentPlaylist);
    }

    public function songEnded()
    {
        if ($this->isRepeat) {
            $this->dispatch('repeatSong');
        } else {
            $this->nextSong();
        }
    }

    public function toggleShuffle()
    {
        $this->isShuffled = !$this->isShuffled;
    }

    public function toggleRepeat()
    {
        $this->isRepeat = !$this->isRepeat;
    }

    public function likeSong($songId)
    {
        if (!Auth::check()) {
            $this->dispatch('showLoginModal');
            return;
        }

        $user = Auth::user();
        $song = Song::find($songId);

        if ($user->likedSongs()->where('song_id', $songId)->exists()) {
            $user->likedSongs()->detach($songId);
        } else {
            $user->likedSongs()->attach($songId);
        }

        $this->dispatch('songLikeToggled', $songId);
    }

    public function updateCurrentTime($time)
    {
        $this->currentTime = $time;
    }

    public function updateVolume($volume)
    {
        $this->volume = $volume;
        $this->dispatch('volumeChanged', $volume);
    }

    public function seekTo($percentage)
    {
        $this->dispatch('seekToPercentage', $percentage);
    }

    public function hideSearchResults()
    {
        $this->showSearchResults = false;
    }

    public function getHomeDataProperty()
    {
        return [
            'featured_playlists' => Playlist::where('is_featured', true)
                ->where('is_public', true)
                ->with('songs')
                ->limit(6)
                ->get(),
            'recent_songs' => Song::with(['artist', 'album'])
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get(),
            'top_artists' => Artist::withCount('songs')
                ->orderBy('songs_count', 'desc')
                ->limit(6)
                ->get(),
            'trending_albums' => Album::with('artist')
                ->withCount('songs')
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get()
        ];
    }

    public function getBrowseDataProperty()
    {
        $data = [];
        
        if ($this->browseFilter === 'all' || $this->browseFilter === 'songs') {
            $data['songs'] = Song::with(['artist', 'album'])
                ->orderBy('plays_count', 'desc')
                ->limit($this->browseFilter === 'songs' ? 20 : 8)
                ->get();
        }
        
        if ($this->browseFilter === 'all' || $this->browseFilter === 'artists') {
            $data['artists'] = Artist::withCount('songs')
                ->orderBy('name')
                ->limit($this->browseFilter === 'artists' ? 12 : 6)
                ->get();
        }
        
        if ($this->browseFilter === 'all' || $this->browseFilter === 'albums') {
            $data['albums'] = Album::with('artist')
                ->orderBy('title')
                ->limit($this->browseFilter === 'albums' ? 12 : 6)
                ->get();
        }
        
        if ($this->browseFilter === 'all' || $this->browseFilter === 'playlists') {
            $data['playlists'] = Playlist::where('is_public', true)
                ->with(['user', 'songs'])
                ->orderBy('created_at', 'desc')
                ->limit($this->browseFilter === 'playlists' ? 12 : 6)
                ->get();
        }
        
        return $data;
    }

    public function getLibraryDataProperty()
    {
        if (!Auth::check()) {
            return [
                'playlists' => collect(),
                'liked_songs' => collect(),
                'recent_plays' => collect()
            ];
        }

        $user = Auth::user();
        
        return [
            'playlists' => $user->playlists()
                ->with('songs')
                ->orderBy('created_at', 'desc')
                ->get(),
            'liked_songs' => $user->likedSongs()
                ->with(['artist', 'album'])
                ->limit(10)
                ->get(),
            'recent_plays' => Play::where('user_id', $user->id)
                ->with(['song.artist', 'song.album'])
                ->orderBy('played_at', 'desc')
                ->limit(10)
                ->get()
        ];
    }

    // Playlist Management Methods
    public function openCreatePlaylistModal()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to create playlists.');
            return;
        }
        
        $this->showCreatePlaylistModal = true;
        $this->newPlaylistName = '';
        $this->newPlaylistDescription = '';
        $this->newPlaylistIsPublic = false;
    }

    public function createPlaylist()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to create playlists.');
            return;
        }

        $this->validate([
            'newPlaylistName' => 'required|string|max:255',
            'newPlaylistDescription' => 'nullable|string|max:1000',
        ]);

        $playlist = Playlist::create([
            'name' => $this->newPlaylistName,
            'description' => $this->newPlaylistDescription,
            'user_id' => Auth::id(),
            'is_public' => $this->newPlaylistIsPublic,
            'is_featured' => false,
        ]);

        $this->loadUserPlaylists();
        $this->showCreatePlaylistModal = false;
        $this->dispatch('playlist-created', ['message' => "Playlist '{$playlist->name}' created successfully!"]);
        
        // If we have a selected song, add it to the new playlist
        if ($this->selectedSongForPlaylist) {
            $this->addSongToPlaylist($playlist->id, $this->selectedSongForPlaylist);
            $this->selectedSongForPlaylist = null;
        }
    }

    public function openAddToPlaylistModal($songId)
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to add songs to playlists.');
            return;
        }

        $this->selectedSongForPlaylist = $songId;
        $this->showAddToPlaylistModal = true;
        $this->loadUserPlaylists();
    }

    public function addToPlaylist($playlistId = null, $songId = null)
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to add songs to playlists.');
            return;
        }

        $songId = $songId ?? $this->selectedSongForPlaylist;
        
        if ($playlistId && $songId) {
            $this->addSongToPlaylist($playlistId, $songId);
        } else {
            $this->openAddToPlaylistModal($songId);
        }
    }

    public function addSongToPlaylist($playlistId, $songId)
    {
        if (!Auth::check()) return;

        $playlist = Playlist::where('id', $playlistId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$playlist) {
            session()->flash('error', 'Playlist not found or you don\'t have permission.');
            return;
        }

        $song = Song::find($songId);
        if (!$song) {
            session()->flash('error', 'Song not found.');
            return;
        }

        // Check if song is already in playlist
        if ($playlist->songs()->where('song_id', $songId)->exists()) {
            $this->dispatch('playlist-message', ['message' => "'{$song->title}' is already in '{$playlist->name}'"]);
            return;
        }

        $playlist->songs()->attach($songId, ['added_at' => now()]);
        $this->showAddToPlaylistModal = false;
        $this->selectedSongForPlaylist = null;
        
        $this->dispatch('playlist-updated', ['message' => "'{$song->title}' added to '{$playlist->name}'"]);
    }

    public function removeSongFromPlaylist($playlistId, $songId)
    {
        if (!Auth::check()) return;

        $playlist = Playlist::where('id', $playlistId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$playlist) return;

        $song = Song::find($songId);
        $playlist->songs()->detach($songId);
        
        $this->dispatch('playlist-updated', ['message' => "'{$song->title}' removed from '{$playlist->name}'"]);
    }

    public function deletePlaylist($playlistId)
    {
        if (!Auth::check()) return;

        $playlist = Playlist::where('id', $playlistId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$playlist) return;

        $playlistName = $playlist->name;
        $playlist->delete();
        $this->loadUserPlaylists();
        
        $this->dispatch('playlist-deleted', ['message' => "Playlist '{$playlistName}' deleted successfully"]);
    }

    public function closeModals()
    {
        $this->showCreatePlaylistModal = false;
        $this->showAddToPlaylistModal = false;
        $this->selectedSongForPlaylist = null;
    }

    public function render()
    {
        $data = [];
        
        switch ($this->currentSection) {
            case 'home':
                $data = $this->homeData;
                break;
            case 'browse':
                $data = $this->browseData;
                break;
            case 'library':
                $data = $this->libraryData;
                break;
        }

        $data['user'] = Auth::user();
        $data['isLiked'] = false;
        
        if ($this->currentSong && Auth::check()) {
            $data['isLiked'] = Auth::user()->likedSongs()->where('song_id', $this->currentSong->id)->exists();
        }

        return view('livewire.music-player', $data);
    }
}
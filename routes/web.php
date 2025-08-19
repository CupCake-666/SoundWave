<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Artists routes (public)
Route::get('/artists', [ArtistController::class, 'index'])->name('artists.index');
Route::get('/artists/{artist}', [ArtistController::class, 'show'])->name('artists.show');

// Albums routes (public)
Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');

// Songs routes (public)
Route::get('/songs/{song}', [SongController::class, 'show'])->name('songs.show');

// Playlists routes (public)
Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
Route::get('/playlists/{playlist}', [PlaylistController::class, 'show'])->name('playlists.show');

// Genres
Route::get('/genres/{genre}', [SongController::class, 'byGenre'])->name('genres.show');

// Premium
Route::get('/premium', function() {
    return view('premium.index');
})->name('premium');

// Auth routes
require __DIR__.'/auth.php';

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
    
    // Settings
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::patch('/settings', [UserController::class, 'updateSettings'])->name('settings.update');
    
    // Library
    Route::get('/library', [UserController::class, 'library'])->name('library');
    Route::get('/liked-songs', [UserController::class, 'likedSongs'])->name('songs.liked');
    
    // Playlists (authenticated actions)
    Route::get('/playlists/create', [PlaylistController::class, 'create'])->name('playlists.create');
    Route::post('/playlists', [PlaylistController::class, 'store'])->name('playlists.store');
    Route::get('/playlists/{playlist}/edit', [PlaylistController::class, 'edit'])->name('playlists.edit');
    Route::patch('/playlists/{playlist}', [PlaylistController::class, 'update'])->name('playlists.update');
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy'])->name('playlists.destroy');
    
    // Artist dashboard (for artists)
    Route::middleware('artist')->group(function () {
        Route::get('/artist/dashboard', [ArtistController::class, 'dashboard'])->name('artist.dashboard');
        Route::get('/artist/songs', [ArtistController::class, 'songs'])->name('artist.songs');
        Route::get('/artist/albums', [ArtistController::class, 'albums'])->name('artist.albums');
        Route::get('/artist/analytics', [ArtistController::class, 'analytics'])->name('artist.analytics');
        
        // Song management
        Route::get('/artist/songs/create', [SongController::class, 'create'])->name('songs.create');
        Route::post('/artist/songs', [SongController::class, 'store'])->name('songs.store');
        Route::get('/artist/songs/{song}/edit', [SongController::class, 'edit'])->name('songs.edit');
        Route::patch('/artist/songs/{song}', [SongController::class, 'update'])->name('songs.update');
        Route::delete('/artist/songs/{song}', [SongController::class, 'destroy'])->name('songs.destroy');
        
        // Album management
        Route::get('/artist/albums/create', [AlbumController::class, 'create'])->name('albums.create');
        Route::post('/artist/albums', [AlbumController::class, 'store'])->name('albums.store');
        Route::get('/artist/albums/{album}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
        Route::patch('/artist/albums/{album}', [AlbumController::class, 'update'])->name('albums.update');
        Route::delete('/artist/albums/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');
    });
});

// API Routes (separate from web routes)
Route::prefix('api')->group(function () {
    // Public API endpoints (no auth required)
    Route::get('/artists', [ArtistController::class, 'apiIndex']);
    Route::get('/albums', [AlbumController::class, 'apiIndex']);
    Route::get('/songs', [SongController::class, 'apiIndex']);
    Route::get('/user', [UserController::class, 'apiUser']);
    
    // Music playback and interactions (auth required)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/track-play', [App\Http\Controllers\Api\MusicController::class, 'trackPlay']);
        Route::post('/songs/{song}/like', [App\Http\Controllers\Api\MusicController::class, 'toggleLike']);
        
        // Search
        Route::get('/search', [SearchController::class, 'index']);
        
        // Playlists API
        Route::get('/playlists/{playlist}/songs', [App\Http\Controllers\Api\PlaylistController::class, 'songs']);
        Route::post('/playlists/{playlist}/songs', [App\Http\Controllers\Api\PlaylistController::class, 'addSong']);
        Route::delete('/playlists/{playlist}/songs/{song}', [App\Http\Controllers\Api\PlaylistController::class, 'removeSong']);
        
        // Follow/Unfollow
        Route::post('/artists/{artist}/follow', [App\Http\Controllers\Api\FollowController::class, 'toggleArtistFollow']);
        Route::post('/users/{user}/follow', [App\Http\Controllers\Api\FollowController::class, 'toggleUserFollow']);
        Route::post('/playlists/{playlist}/follow', [App\Http\Controllers\Api\FollowController::class, 'togglePlaylistFollow']);
    });
});

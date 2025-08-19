<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Song;
use App\Models\Playlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'demo@soundwave.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        // Create demo artists
        $artists = [
            ['name' => 'Luna Echo', 'bio' => 'Dreamy electronic soundscapes'],
            ['name' => 'Neon Dreams', 'bio' => 'Synthwave and retrowave pioneer'],
            ['name' => 'Cosmic Waves', 'bio' => 'Ambient space music'],
            ['name' => 'Midnight Pulse', 'bio' => 'Dark electronic beats'],
            ['name' => 'Aurora Beats', 'bio' => 'Uplifting trance music'],
            ['name' => 'Velvet Sound', 'bio' => 'Smooth jazz and lounge'],
        ];

        $createdArtists = [];
        foreach ($artists as $artistData) {
            $createdArtists[] = Artist::create([
                'name' => $artistData['name'],
                'bio' => $artistData['bio'],
                'monthly_listeners' => rand(100000, 5000000),
            ]);
        }

        // Create demo albums
        $albums = [];
        foreach ($createdArtists as $artist) {
            $album = Album::create([
                'title' => $artist->name . ' Collection',
                'artist_id' => $artist->id,
                'release_year' => rand(2020, 2024),
                'genre' => ['Electronic', 'Ambient', 'Synthwave', 'Jazz', 'Trance'][array_rand(['Electronic', 'Ambient', 'Synthwave', 'Jazz', 'Trance'])],
            ]);
            $albums[] = $album;
        }

        // Create demo songs
        $songTitles = [
            'Midnight Reverie', 'Stellar Nights', 'Echo Chamber', 'Moonbeam Dance',
            'Electric Pulse', 'Neon Glow', 'Cyber Love', 'Digital Rain',
            'Galaxy Storm', 'Astral Journey', 'Cosmic Dance', 'Stardust Trail',
            'Dark Energy', 'Shadow Beat', 'Midnight Hour', 'Urban Nights',
            'Northern Lights', 'Aurora Borealis', 'Polar Wind', 'Ice Crystal',
            'Smooth Operator', 'Silk Road', 'Velvet Dreams', 'Jazz Lounge'
        ];

        $songs = [];
        foreach ($albums as $albumIndex => $album) {
            for ($i = 0; $i < 4; $i++) {
                $titleIndex = ($albumIndex * 4) + $i;
                if ($titleIndex < count($songTitles)) {
                    $song = Song::create([
                        'title' => $songTitles[$titleIndex],
                        'artist_id' => $album->artist_id,
                        'album_id' => $album->id,
                        'duration' => rand(180, 300),
                        'track_number' => $i + 1,
                        'plays_count' => rand(1000, 100000),
                        'genre' => $album->genre,
                    ]);
                    $songs[] = $song;
                }
            }
        }

        // Create demo playlists
        $playlists = [
            [
                'name' => 'Top Hits 2024',
                'description' => 'The biggest hits of the year',
                'is_featured' => true,
            ],
            [
                'name' => 'Chill Vibes',
                'description' => 'Relax and unwind with these smooth sounds',
                'is_featured' => true,
            ],
            [
                'name' => 'Electronic Dreams',
                'description' => 'The best in electronic music',
                'is_featured' => true,
            ],
            [
                'name' => 'Study Focus',
                'description' => 'Music for concentration and focus',
                'is_featured' => false,
            ],
            [
                'name' => 'Night Drive',
                'description' => 'Perfect soundtrack for late night drives',
                'is_featured' => false,
            ],
        ];

        foreach ($playlists as $playlistData) {
            $playlist = Playlist::create([
                'name' => $playlistData['name'],
                'description' => $playlistData['description'],
                'is_public' => true,
                'is_featured' => $playlistData['is_featured'],
                'user_id' => $user->id,
            ]);

            // Add random songs to playlist
            $randomSongs = collect($songs)->random(rand(5, 10));
            $playlist->songs()->attach($randomSongs->pluck('id'));
        }

        // Create some likes for the demo user
        $randomLikedSongs = collect($songs)->random(8);
        $user->likedSongs()->attach($randomLikedSongs->pluck('id'));

        // Create some play records for the demo user
        foreach (collect($songs)->random(15) as $song) {
            \App\Models\Play::create([
                'user_id' => $user->id,
                'song_id' => $song->id,
                'played_at' => now()->subDays(rand(0, 30)),
            ]);
        }
    }
}

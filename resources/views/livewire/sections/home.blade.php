<!-- Hero Section -->
<div class="bg-gradient-to-r from-green-400/20 to-blue-600/20 rounded-2xl p-8 mb-8">
    <div class="max-w-2xl">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            Good {{ ucfirst(\App\Helpers\TimeHelper::getTimeGreeting()) }}<span class="text-green-400">!</span>
        </h1>
        <p class="text-xl text-gray-300 mb-6">Ready to dive into your music universe?</p>
        <div class="flex flex-wrap gap-4">
            <button wire:click="switchSection('browse')" 
                    class="bg-white text-black px-6 py-3 rounded-full font-medium hover:bg-gray-200 transition-colors">
                Explore Music
            </button>
            @auth
            <button wire:click="switchSection('library')" 
                    class="border border-white/20 text-white px-6 py-3 rounded-full font-medium hover:bg-white/10 transition-colors">
                My Library
            </button>
            @endauth
        </div>
    </div>
</div>

<!-- Featured Playlists -->
@if(isset($featured_playlists) && $featured_playlists->count() > 0)
<section class="mb-8">
    <h2 class="text-2xl font-bold mb-6">Featured Playlists</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featured_playlists as $playlist)
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl p-6 hover:bg-gray-700/50 transition-colors cursor-pointer group">
            <div class="flex items-center space-x-4 mb-4">
                <img src="{{ $playlist->cover_image ?? 'https://picsum.photos/80/80?random=' . $playlist->id }}" 
                     alt="{{ $playlist->name }}" 
                     class="w-16 h-16 rounded-lg object-cover">
                <div class="flex-1 min-w-0">
                    <h3 class="font-medium text-white truncate">{{ $playlist->name }}</h3>
                    <p class="text-gray-400 text-sm truncate">{{ $playlist->description }}</p>
                    <p class="text-gray-500 text-xs">{{ $playlist->songs->count() }} songs</p>
                </div>
                <button class="opacity-0 group-hover:opacity-100 bg-green-500 text-white p-2 rounded-full hover:bg-green-600 transition-all">
                    <i class="fas fa-play text-sm"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Recent Songs -->
@if(isset($recent_songs) && $recent_songs->count() > 0)
<section class="mb-8">
    <h2 class="text-2xl font-bold mb-6">Latest Releases</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach($recent_songs as $song)
        <div class="group cursor-pointer" wire:click="playSong({{ $song->id }})">
            <div class="relative mb-3">
                <img src="{{ $song->album->cover_image ?? 'https://picsum.photos/200/200?random=' . $song->id }}" 
                     alt="{{ $song->title }}" 
                     class="w-full aspect-square rounded-lg object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <button class="bg-green-500 text-white p-3 rounded-full hover:bg-green-600 hover:scale-105 transition-all">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
            </div>
            <h3 class="font-medium text-white text-sm truncate">{{ $song->title }}</h3>
            <p class="text-gray-400 text-xs truncate">{{ $song->artist->name }}</p>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Top Artists -->
@if(isset($top_artists) && $top_artists->count() > 0)
<section class="mb-8">
    <h2 class="text-2xl font-bold mb-6">Popular Artists</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($top_artists as $artist)
        <div class="group cursor-pointer text-center">
            <div class="relative mb-3">
                <img src="{{ $artist->image ?? 'https://picsum.photos/150/150?random=' . $artist->id }}" 
                     alt="{{ $artist->name }}" 
                     class="w-full aspect-square rounded-full object-cover mx-auto">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity rounded-full">
                    <button class="bg-green-500 text-white p-2 rounded-full hover:bg-green-600 hover:scale-105 transition-all">
                        <i class="fas fa-play text-sm"></i>
                    </button>
                </div>
            </div>
            <h3 class="font-medium text-white text-sm truncate">{{ $artist->name }}</h3>
            <p class="text-gray-400 text-xs">{{ $artist->songs_count }} songs</p>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Trending Albums -->
@if(isset($trending_albums) && $trending_albums->count() > 0)
<section class="mb-8">
    <h2 class="text-2xl font-bold mb-6">Trending Albums</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($trending_albums as $album)
        <div class="bg-gray-800/30 rounded-xl p-4 hover:bg-gray-700/30 transition-colors cursor-pointer group">
            <div class="relative mb-4">
                <img src="{{ $album->cover_image ?? 'https://picsum.photos/200/200?random=' . $album->id }}" 
                     alt="{{ $album->title }}" 
                     class="w-full aspect-square rounded-lg object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity rounded-lg">
                    <button class="bg-green-500 text-white p-3 rounded-full hover:bg-green-600 hover:scale-105 transition-all">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
            </div>
            <h3 class="font-medium text-white truncate">{{ $album->title }}</h3>
            <p class="text-gray-400 text-sm truncate">{{ $album->artist->name }}</p>
            <p class="text-gray-500 text-xs">{{ $album->songs_count }} tracks • {{ $album->release_year ?? 'Unknown' }}</p>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Quick Access -->
@auth
<section class="mb-8">
    <h2 class="text-2xl font-bold mb-6">Quick Access</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <button wire:click="switchSection('library')" 
                class="bg-gradient-to-br from-green-500/20 to-green-600/20 border border-green-500/30 rounded-xl p-6 hover:from-green-500/30 hover:to-green-600/30 transition-colors text-left group">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fas fa-heart text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Liked Songs</h3>
                    <p class="text-green-400 text-sm">Your favorites</p>
                </div>
            </div>
        </button>
        
        <button wire:click="switchSection('library')" 
                class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/30 rounded-xl p-6 hover:from-blue-500/30 hover:to-blue-600/30 transition-colors text-left group">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fas fa-list text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Your Playlists</h3>
                    <p class="text-blue-400 text-sm">Made by you</p>
                </div>
            </div>
        </button>
        
        <button wire:click="switchSection('library')" 
                class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 border border-purple-500/30 rounded-xl p-6 hover:from-purple-500/30 hover:to-purple-600/30 transition-colors text-left group">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Recently Played</h3>
                    <p class="text-purple-400 text-sm">Your history</p>
                </div>
            </div>
        </button>
        
        <button wire:click="switchSection('browse')" 
                class="bg-gradient-to-br from-orange-500/20 to-orange-600/20 border border-orange-500/30 rounded-xl p-6 hover:from-orange-500/30 hover:to-orange-600/30 transition-colors text-left group">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="fas fa-compass text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Discover</h3>
                    <p class="text-orange-400 text-sm">Find new music</p>
                </div>
            </div>
        </button>
    </div>
</section>
@endauth

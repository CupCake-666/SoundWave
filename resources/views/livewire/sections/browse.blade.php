<!-- Filter Tabs -->
<div class="mb-8">
    <div class="flex flex-wrap gap-2 mb-6">
        <button wire:click="$set('browseFilter', 'all')" 
                class="px-4 py-2 rounded-full text-sm font-medium transition-colors 
                       {{ !isset($browseFilter) || $browseFilter === 'all' ? 'bg-green-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
            All
        </button>
        <button wire:click="$set('browseFilter', 'songs')" 
                class="px-4 py-2 rounded-full text-sm font-medium transition-colors 
                       {{ isset($browseFilter) && $browseFilter === 'songs' ? 'bg-green-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
            Songs
        </button>
        <button wire:click="$set('browseFilter', 'artists')" 
                class="px-4 py-2 rounded-full text-sm font-medium transition-colors 
                       {{ isset($browseFilter) && $browseFilter === 'artists' ? 'bg-green-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
            Artists
        </button>
        <button wire:click="$set('browseFilter', 'albums')" 
                class="px-4 py-2 rounded-full text-sm font-medium transition-colors 
                       {{ isset($browseFilter) && $browseFilter === 'albums' ? 'bg-green-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
            Albums
        </button>
        <button wire:click="$set('browseFilter', 'playlists')" 
                class="px-4 py-2 rounded-full text-sm font-medium transition-colors 
                       {{ isset($browseFilter) && $browseFilter === 'playlists' ? 'bg-green-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
            Playlists
        </button>
    </div>
</div>

<!-- Songs Section -->
@if(!isset($browseFilter) || $browseFilter === 'all' || $browseFilter === 'songs')
<section class="mb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Popular Songs</h2>
        @if(!isset($browseFilter) || $browseFilter === 'all')
        <button wire:click="$set('browseFilter', 'songs')" class="text-green-400 hover:text-green-300 text-sm">
            View all
        </button>
        @endif
    </div>
    
    @if(isset($songs) && count($songs) > 0)
    <div class="space-y-2">
        @foreach($songs as $index => $song)
        <div class="flex items-center p-3 rounded-lg hover:bg-gray-800/50 group cursor-pointer transition-colors"
             wire:click="playSong({{ $song->id }})">
            <div class="flex items-center space-x-4 flex-1 min-w-0">
                <div class="text-gray-400 text-sm w-6 text-center group-hover:hidden">{{ $index + 1 }}</div>
                <button class="hidden group-hover:block text-white hover:text-green-400">
                    <i class="fas fa-play"></i>
                </button>
                <img src="{{ $song->album->cover_image ?? 'https://picsum.photos/48/48?random=' . $song->id }}" 
                     alt="{{ $song->title }}" 
                     class="w-12 h-12 rounded object-cover">
                <div class="flex-1 min-w-0">
                    <h3 class="font-medium text-white truncate">{{ $song->title }}</h3>
                    <p class="text-gray-400 text-sm truncate">{{ $song->artist->name }}</p>
                </div>
            </div>
            <div class="hidden md:block text-gray-400 text-sm">{{ $song->album->title }}</div>
            <div class="text-gray-400 text-sm ml-4">
                {{ gmdate('i:s', $song->duration) }}
            </div>
            <div class="flex items-center space-x-2 ml-4">
                @auth
                <button wire:click.stop="openAddToPlaylistModal({{ $song->id }})" 
                        class="text-gray-400 hover:text-green-400 transition-colors p-1"
                        title="Add to playlist">
                    <i class="fas fa-plus"></i>
                </button>
                @endauth
                <button wire:click.stop="likeSong({{ $song->id }})" 
                        class="text-gray-400 hover:text-red-500 transition-colors p-1"
                        title="Like song">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @endif
    @endif
</section>
@endif

<!-- Artists Section -->
@if(!isset($browseFilter) || $browseFilter === 'all' || $browseFilter === 'artists')
<section class="mb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Popular Artists</h2>
        @if(!isset($browseFilter) || $browseFilter === 'all')
        <button wire:click="$set('browseFilter', 'artists')" class="text-green-400 hover:text-green-300 text-sm">
            View all
        </button>
        @endif
    </div>
    
    @if(isset($artists) && count($artists) > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($artists as $artist)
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
    @endif
    @endif
</section>
@endif

<!-- Albums Section -->
@if(!isset($browseFilter) || $browseFilter === 'all' || $browseFilter === 'albums')
<section class="mb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Popular Albums</h2>
        @if(!isset($browseFilter) || $browseFilter === 'all')
        <button wire:click="$set('browseFilter', 'albums')" class="text-green-400 hover:text-green-300 text-sm">
            View all
        </button>
        @endif
    </div>
    
    @if(isset($albums) && count($albums) > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($albums as $album)
        <div class="group cursor-pointer">
            <div class="relative mb-3">
                <img src="{{ $album->cover_image ?? 'https://picsum.photos/200/200?random=' . $album->id }}" 
                     alt="{{ $album->title }}" 
                     class="w-full aspect-square rounded-lg object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity rounded-lg">
                    <button class="bg-green-500 text-white p-3 rounded-full hover:bg-green-600 hover:scale-105 transition-all">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
            </div>
            <h3 class="font-medium text-white text-sm truncate">{{ $album->title }}</h3>
            <p class="text-gray-400 text-xs truncate">{{ $album->artist->name }}</p>
        </div>
        @endforeach
    </div>
    @endif
    @endif
</section>
@endif

<!-- Playlists Section -->
@if(!isset($browseFilter) || $browseFilter === 'all' || $browseFilter === 'playlists')
<section class="mb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Public Playlists</h2>
        @if(!isset($browseFilter) || $browseFilter === 'all')
        <button wire:click="$set('browseFilter', 'playlists')" class="text-green-400 hover:text-green-300 text-sm">
            View all
        </button>
        @endif
    </div>
    
    @if(isset($playlists) && count($playlists) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($playlists as $playlist)
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl p-6 hover:bg-gray-700/50 transition-colors cursor-pointer group">
            <div class="flex items-center space-x-4 mb-4">
                <img src="{{ $playlist->cover_image ?? 'https://picsum.photos/80/80?random=' . $playlist->id }}" 
                     alt="{{ $playlist->name }}" 
                     class="w-16 h-16 rounded-lg object-cover">
                <div class="flex-1 min-w-0">
                    <h3 class="font-medium text-white truncate">{{ $playlist->name }}</h3>
                    <p class="text-gray-400 text-sm truncate">{{ $playlist->description }}</p>
                    <p class="text-gray-500 text-xs">
                        by {{ $playlist->user->name ?? 'Unknown' }} • {{ $playlist->songs->count() }} songs
                    </p>
                </div>
                <button class="opacity-0 group-hover:opacity-100 bg-green-500 text-white p-2 rounded-full hover:bg-green-600 transition-all">
                    <i class="fas fa-play text-sm"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @endif
    @endif
</section>
@endif

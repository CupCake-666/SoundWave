@guest
<div class="text-center py-16">
    <div class="max-w-md mx-auto">
        <div class="w-24 h-24 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-music text-2xl text-gray-400"></i>
        </div>
        <h2 class="text-2xl font-bold mb-4">Create your first playlist</h2>
        <p class="text-gray-400 mb-6">It's easy, we'll help you</p>
        <a href="/register" class="bg-white text-black px-6 py-3 rounded-full font-medium hover:bg-gray-200 transition-colors">
            Sign up free
        </a>
    </div>
</div>
@endguest

@auth
<div class="space-y-8">
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-green-500/20 to-green-600/20 border border-green-500/30 rounded-xl p-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-heart text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Liked Songs</h3>
                    <p class="text-green-400 text-sm">{{ count($liked_songs ?? []) }} songs</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/30 rounded-xl p-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-list text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Your Playlists</h3>
                    <p class="text-blue-400 text-sm">{{ count($userPlaylists ?? []) }} playlists</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 border border-purple-500/30 rounded-xl p-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <div>
                    <h3 class="font-medium text-white">Recently Played</h3>
                    <p class="text-purple-400 text-sm">{{ count($recent_plays ?? []) }} tracks</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liked Songs -->
    @if(isset($liked_songs) && count($liked_songs) > 0)
    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Liked Songs</h2>
            <button class="text-green-400 hover:text-green-300 text-sm">View all</button>
        </div>
        
        <div class="space-y-2">
            @foreach($liked_songs as $index => $song)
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
                <button wire:click.stop="likeSong({{ $song->id }})" 
                        class="ml-4 text-red-500 hover:text-red-400 transition-colors">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Your Playlists -->
    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Your Playlists</h2>
            <button wire:click="openCreatePlaylistModal" 
                    class="bg-white text-black px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                <i class="fas fa-plus mr-2"></i>Create Playlist
            </button>
        </div>
        
        @if(count($userPlaylists) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($userPlaylists as $playlist)
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl p-6 hover:bg-gray-700/50 transition-colors group">
                <div class="relative mb-4">
                    <img src="{{ $playlist['cover_image'] ?? 'https://picsum.photos/200/200?random=' . $playlist['id'] }}" 
                         alt="{{ $playlist['name'] }}" 
                         class="w-full aspect-square rounded-lg object-cover">
                    <button class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 bg-green-500 text-white p-3 rounded-full hover:bg-green-600 transition-all transform translate-y-2 group-hover:translate-y-0">
                        <i class="fas fa-play text-sm"></i>
                    </button>
                </div>
                <div class="space-y-2">
                    <h3 class="font-medium text-white truncate">{{ $playlist['name'] }}</h3>
                    <p class="text-gray-400 text-sm truncate">{{ $playlist['description'] ?? 'No description' }}</p>
                    <div class="flex items-center justify-between">
                        <p class="text-gray-500 text-xs">Created by you</p>
                        <div class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="text-gray-400 hover:text-white p-1">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                            <button wire:click="deletePlaylist({{ $playlist['id'] }})" 
                                    onclick="return confirm('Are you sure you want to delete this playlist?')"
                                    class="text-gray-400 hover:text-red-400 p-1">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-gray-700 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-list text-2xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Create your first playlist</h3>
                <p class="text-gray-400 mb-6">Collect your favorite songs and organize them however you like.</p>
                <button wire:click="openCreatePlaylistModal" 
                        class="bg-white text-black px-6 py-3 rounded-full font-medium hover:bg-gray-200 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Create Playlist
                </button>
            </div>
        </div>
        @endif
    </section>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Recently Played -->
    @if(isset($recent_plays) && count($recent_plays) > 0)
    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Recently Played</h2>
            <button class="text-gray-400 hover:text-white text-sm">Clear history</button>
        </div>
        
        <div class="space-y-2">
            @foreach($recent_plays as $index => $play)
            <div class="flex items-center p-3 rounded-lg hover:bg-gray-800/50 group cursor-pointer transition-colors"
                 wire:click="playSong({{ $play->song->id }})">
                <div class="flex items-center space-x-4 flex-1 min-w-0">
                    <div class="text-gray-400 text-sm w-6 text-center group-hover:hidden">{{ $index + 1 }}</div>
                    <button class="hidden group-hover:block text-white hover:text-green-400">
                        <i class="fas fa-play"></i>
                    </button>
                    <img src="{{ $play->song->album->cover_image ?? 'https://picsum.photos/48/48?random=' . $play->song->id }}" 
                         alt="{{ $play->song->title }}" 
                         class="w-12 h-12 rounded object-cover">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium text-white truncate">{{ $play->song->title }}</h3>
                        <p class="text-gray-400 text-sm truncate">{{ $play->song->artist->name }}</p>
                    </div>
                </div>
                <div class="hidden md:block text-gray-400 text-sm">
                    {{ $play->played_at->diffForHumans() }}
                </div>
                <div class="text-gray-400 text-sm ml-4">
                    {{ gmdate('i:s', $play->song->duration) }}
                </div>
                <button wire:click.stop="likeSong({{ $play->song->id }})" 
                        class="ml-4 text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Empty State for New Users -->
    @if((!isset($playlists) || count($playlists) === 0) && (!isset($liked_songs) || count($liked_songs) === 0) && (!isset($recent_plays) || count($recent_plays) === 0))
    <div class="text-center py-16">
        <div class="max-w-md mx-auto">
            <div class="w-24 h-24 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-music text-2xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold mb-4">Start building your library</h2>
            <p class="text-gray-400 mb-6">Discover new music, create playlists, and like your favorite songs</p>
            <button wire:click="switchSection('browse')" class="bg-white text-black px-6 py-3 rounded-full font-medium hover:bg-gray-200 transition-colors">
                Explore Music
            </button>
        </div>
    </div>
    @endif
</div>
@endauth

<div class="bg-gradient-to-br from-gray-900 via-black to-gray-800 min-h-screen text-white">
    <!-- Header -->
    <header class="bg-black/50 backdrop-blur-lg border-b border-white/10 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="text-2xl font-bold text-white">
                        🎵 <span class="bg-gradient-to-r from-green-400 to-blue-500 bg-clip-text text-transparent">SoundWave</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <button wire:click="switchSection('home')" 
                            class="{{ $currentSection === 'home' ? 'text-white border-b-2 border-green-400' : 'text-gray-300 hover:text-green-400' }} transition-colors">
                        Home
                    </button>
                    <button wire:click="switchSection('browse')" 
                            class="{{ $currentSection === 'browse' ? 'text-white border-b-2 border-green-400' : 'text-gray-300 hover:text-green-400' }} transition-colors">
                        Browse
                    </button>
                    @auth
                    <button wire:click="switchSection('library')" 
                            class="{{ $currentSection === 'library' ? 'text-white border-b-2 border-green-400' : 'text-gray-300 hover:text-green-400' }} transition-colors">
                        Your Library
                    </button>
                    @endauth
                </nav>

                <!-- Search -->
                <div class="hidden md:flex items-center space-x-4 relative">
                    <div class="relative">
                        <input type="text" 
                               wire:model.live.debounce.300ms="searchQuery"
                               wire:focus="$set('showSearchResults', true)"
                               placeholder="Search songs, artists..." 
                               class="bg-white/10 border border-white/20 rounded-full px-4 py-2 text-white placeholder-gray-400 w-64 focus:outline-none focus:border-green-500">
                        <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white">
                            <i class="fas fa-search"></i>
                        </button>
                        
                        <!-- Search Results Dropdown -->
                        @if($showSearchResults && !empty($searchResults))
                        <div class="absolute top-full left-0 right-0 bg-gray-800 border border-gray-600 rounded-lg mt-1 max-h-96 overflow-y-auto z-50"
                             x-data
                             x-show="true"
                             @click.away="$wire.hideSearchResults()">
                            
                            @if(!empty($searchResults['songs']) && count($searchResults['songs']) > 0)
                            <div class="p-2">
                                <h4 class="text-sm font-medium text-gray-400 mb-2">Songs</h4>
                                @foreach($searchResults['songs'] as $song)
                                <div class="flex items-center p-2 hover:bg-gray-700 rounded cursor-pointer"
                                     wire:click="playSong({{ $song->id }})">
                                    <img src="{{ $song->album->cover_image ?? 'https://picsum.photos/40/40?random=' . $song->id }}" 
                                         alt="{{ $song->title }}" 
                                         class="w-10 h-10 rounded object-cover">
                                    <div class="ml-3 flex-1 min-w-0">
                                        <p class="text-white text-sm font-medium truncate">{{ $song->title }}</p>
                                        <p class="text-gray-400 text-xs truncate">{{ $song->artist->name }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            @if(!empty($searchResults['artists']) && count($searchResults['artists']) > 0)
                            <div class="p-2 border-t border-gray-700">
                                <h4 class="text-sm font-medium text-gray-400 mb-2">Artists</h4>
                                @foreach($searchResults['artists'] as $artist)
                                <div class="flex items-center p-2 hover:bg-gray-700 rounded cursor-pointer">
                                    <img src="{{ $artist->image ?? 'https://picsum.photos/40/40?random=' . $artist->id }}" 
                                         alt="{{ $artist->name }}" 
                                         class="w-10 h-10 rounded-full object-cover">
                                    <div class="ml-3">
                                        <p class="text-white text-sm font-medium">{{ $artist->name }}</p>
                                        <p class="text-gray-400 text-xs">Artist</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- User Section -->
                <div class="flex items-center space-x-4">
                    @guest
                    <a href="/login" class="px-4 py-2 text-gray-300 hover:text-white transition-colors">Login</a>
                    <a href="/register" class="px-4 py-2 bg-white text-black rounded-full font-medium hover:bg-gray-200 transition-colors">Sign Up</a>
                    @endguest
                    
                    @auth
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 text-white hover:text-green-400">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-sm font-bold">
                                {{ substr($user->name ?? 'U', 0, 1) }}
                            </div>
                            <span class="hidden md:block">{{ $user->name ?? 'User' }}</span>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg border border-gray-600 py-2 z-50">
                            <a href="#" class="block px-4 py-2 text-gray-300 hover:text-white hover:bg-gray-700">Profile</a>
                            <a href="#" class="block px-4 py-2 text-gray-300 hover:text-white hover:bg-gray-700">Settings</a>
                            <hr class="border-gray-600 my-2">
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-300 hover:text-white hover:bg-gray-700">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-32">
        @if($currentSection === 'home')
            @include('livewire.sections.home')
        @elseif($currentSection === 'browse')
            @include('livewire.sections.browse')
        @elseif($currentSection === 'library')
            @include('livewire.sections.library')
        @endif
    </main>

    <!-- Now Playing Bar -->
    @if($currentSong)
    <div class="fixed bottom-0 left-0 right-0 bg-black/90 backdrop-blur-lg border-t border-white/10 p-4 z-50"
         x-data="musicPlayer()" 
         x-init="initPlayer()"
         @song-changed.window="handleSongChange($event.detail)"
         @play-pause-toggled.window="handlePlayPause($event.detail)"
         @volume-changed.window="handleVolumeChange($event.detail)"
         @seek-to-percentage.window="seekToPercentage($event.detail)"
         @repeat-song.window="repeatCurrentSong()">
        
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Song Info -->
            <div class="flex items-center space-x-4 min-w-0 flex-1">
                <img src="{{ $currentSong->album->cover_image ?? 'https://picsum.photos/56/56?random=' . $currentSong->id }}" 
                     alt="{{ $currentSong->title }}" 
                     class="w-14 h-14 rounded-lg object-cover">
                <div class="min-w-0">
                    <h4 class="text-white font-medium truncate">{{ $currentSong->title }}</h4>
                    <p class="text-gray-400 text-sm truncate">{{ $currentSong->artist->name }}</p>
                </div>
                <button wire:click="likeSong({{ $currentSong->id }})" 
                        class="text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fas fa-heart @if($isLiked) text-red-500 @endif"></i>
                </button>
            </div>
            
            <!-- Controls -->
            <div class="flex flex-col items-center space-y-2">
                <div class="flex items-center space-x-4">
                    <button wire:click="previousSong" class="text-gray-400 hover:text-white">
                        <i class="fas fa-step-backward"></i>
                    </button>
                    <button wire:click="togglePlayPause" 
                            class="bg-white text-black rounded-full p-3 hover:bg-gray-200">
                        <i class="fas {{ $isPlaying ? 'fa-pause' : 'fa-play' }}"></i>
                    </button>
                    <button wire:click="nextSong" class="text-gray-400 hover:text-white">
                        <i class="fas fa-step-forward"></i>
                    </button>
                    <button wire:click="toggleShuffle" 
                            class="text-gray-400 hover:text-white {{ $isShuffled ? 'text-green-400' : '' }}">
                        <i class="fas fa-random"></i>
                    </button>
                    <button wire:click="toggleRepeat" 
                            class="text-gray-400 hover:text-white {{ $isRepeat ? 'text-green-400' : '' }}">
                        <i class="fas fa-redo"></i>
                    </button>
                </div>
                
                <!-- Progress Bar -->
                <div class="flex items-center space-x-2 w-full max-w-md">
                    <span x-text="formatTime(currentTime)" class="text-gray-400 text-xs">0:00</span>
                    <div class="flex-1 bg-gray-600 rounded-full h-1 cursor-pointer relative" 
                         @click="seekToPosition($event)">
                        <div class="bg-green-500 h-1 rounded-full transition-all" 
                             :style="`width: ${progressPercentage}%`"></div>
                    </div>
                    <span x-text="formatTime(duration)" class="text-gray-400 text-xs">0:00</span>
                </div>
            </div>
            
            <!-- Volume -->
            <div class="flex items-center space-x-2 min-w-0 flex-1 justify-end">
                <button @click="toggleMute()" class="text-gray-400 hover:text-white">
                    <i :class="volumeIcon"></i>
                </button>
                <div class="w-20 bg-gray-600 rounded-full h-1 cursor-pointer relative" 
                     @click="setVolume($event)">
                    <div class="bg-white h-1 rounded-full" 
                         :style="`width: ${volume}%`"></div>
                </div>
            </div>
        </div>

        <!-- Hidden Audio Element -->
        <audio x-ref="audioPlayer" 
               @timeupdate="updateTime()" 
               @loadedmetadata="updateDuration()"
               @ended="$wire.songEnded()">
            <source :src="currentAudioUrl" type="audio/mpeg">
        </audio>
    </div>
    @endif

    <script>
        function musicPlayer() {
            return {
                currentTime: 0,
                duration: 0,
                volume: {{ $volume }},
                isMuted: false,
                currentAudioUrl: '',
                
                get progressPercentage() {
                    return this.duration > 0 ? (this.currentTime / this.duration) * 100 : 0;
                },
                
                get volumeIcon() {
                    if (this.isMuted || this.volume === 0) return 'fas fa-volume-mute';
                    if (this.volume < 50) return 'fas fa-volume-down';
                    return 'fas fa-volume-up';
                },
                
                initPlayer() {
                    this.$refs.audioPlayer.volume = this.volume / 100;
                    
                    // Toast notifications for playlist actions
                    window.addEventListener('playlist-created', event => {
                        this.showToast(event.detail.message, 'success');
                    });
                    
                    window.addEventListener('playlist-updated', event => {
                        this.showToast(event.detail.message, 'success');
                    });
                    
                    window.addEventListener('playlist-deleted', event => {
                        this.showToast(event.detail.message, 'info');
                    });
                    
                    window.addEventListener('playlist-message', event => {
                        this.showToast(event.detail.message, 'warning');
                    });
                },
                
                showToast(message, type = 'info') {
                    const colors = {
                        success: 'bg-green-500',
                        error: 'bg-red-500',
                        warning: 'bg-yellow-500',
                        info: 'bg-blue-500'
                    };
                    
                    const toast = document.createElement('div');
                    toast.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300`;
                    toast.textContent = message;
                    
                    document.body.appendChild(toast);
                    
                    // Slide in
                    setTimeout(() => {
                        toast.classList.remove('translate-x-full');
                    }, 100);
                    
                    // Remove after 4 seconds
                    setTimeout(() => {
                        toast.classList.add('translate-x-full');
                        setTimeout(() => {
                            document.body.removeChild(toast);
                        }, 300);
                    }, 4000);
                },
                
                handleSongChange(data) {
                    this.currentAudioUrl = data.song.file_path || data.song.preview_url || '';
                    this.$nextTick(() => {
                        if (this.currentAudioUrl && data.isPlaying) {
                            this.$refs.audioPlayer.play();
                        }
                    });
                },
                
                handlePlayPause(isPlaying) {
                    if (isPlaying) {
                        this.$refs.audioPlayer.play();
                    } else {
                        this.$refs.audioPlayer.pause();
                    }
                },
                
                handleVolumeChange(volume) {
                    this.volume = volume;
                    this.$refs.audioPlayer.volume = volume / 100;
                },
                
                updateTime() {
                    this.currentTime = this.$refs.audioPlayer.currentTime;
                    this.$wire.updateCurrentTime(this.currentTime);
                },
                
                updateDuration() {
                    this.duration = this.$refs.audioPlayer.duration;
                },
                
                seekToPosition(event) {
                    const rect = event.target.getBoundingClientRect();
                    const percentage = (event.clientX - rect.left) / rect.width;
                    this.seekToPercentage(percentage * 100);
                },
                
                seekToPercentage(percentage) {
                    if (this.duration > 0) {
                        this.$refs.audioPlayer.currentTime = (percentage / 100) * this.duration;
                    }
                },
                
                setVolume(event) {
                    const rect = event.target.getBoundingClientRect();
                    const percentage = (event.clientX - rect.left) / rect.width * 100;
                    this.volume = Math.max(0, Math.min(100, percentage));
                    this.isMuted = false;
                    this.$wire.updateVolume(this.volume);
                },
                
                toggleMute() {
                    this.isMuted = !this.isMuted;
                    this.$refs.audioPlayer.volume = this.isMuted ? 0 : this.volume / 100;
                },
                
                repeatCurrentSong() {
                    this.$refs.audioPlayer.currentTime = 0;
                    this.$refs.audioPlayer.play();
                },
                
                formatTime(seconds) {
                    if (isNaN(seconds)) return '0:00';
                    const minutes = Math.floor(seconds / 60);
                    const remainingSeconds = Math.floor(seconds % 60);
                    return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
                }
            }
        }
    </script>

    <!-- Create Playlist Modal -->
    <div x-show="$wire.showCreatePlaylistModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         @click.self="$wire.closeModals()">
        <div class="bg-gray-800 rounded-xl p-6 w-full max-w-md">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">Create New Playlist</h3>
                <button wire:click="closeModals" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form wire:submit.prevent="createPlaylist" class="space-y-4">
                <div>
                    <label for="playlistName" class="block text-sm font-medium text-gray-300 mb-2">Playlist Name</label>
                    <input type="text" 
                           id="playlistName"
                           wire:model="newPlaylistName" 
                           placeholder="My Awesome Playlist"
                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           required>
                    @error('newPlaylistName') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="playlistDescription" class="block text-sm font-medium text-gray-300 mb-2">Description (Optional)</label>
                    <textarea id="playlistDescription"
                              wire:model="newPlaylistDescription" 
                              placeholder="Tell us about your playlist..."
                              rows="3"
                              class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"></textarea>
                    @error('newPlaylistDescription') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex items-center space-x-3">
                    <input type="checkbox" 
                           id="playlistPublic"
                           wire:model="newPlaylistIsPublic" 
                           class="w-4 h-4 text-green-500 bg-gray-700 border-gray-600 rounded focus:ring-green-500 focus:ring-2">
                    <label for="playlistPublic" class="text-sm text-gray-300">Make this playlist public</label>
                </div>
                
                <div class="flex items-center justify-end space-x-3 pt-4">
                    <button type="button" 
                            wire:click="closeModals"
                            class="px-4 py-2 text-gray-400 hover:text-white transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-green-500 text-white px-6 py-2 rounded-full font-medium hover:bg-green-600 transition-colors">
                        Create Playlist
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add to Playlist Modal -->
    <div x-show="$wire.showAddToPlaylistModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         @click.self="$wire.closeModals()">
        <div class="bg-gray-800 rounded-xl p-6 w-full max-w-md">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">Add to Playlist</h3>
                <button wire:click="closeModals" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="space-y-3">
                <!-- Create New Playlist Option -->
                <button wire:click="openCreatePlaylistModal" 
                        class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 transition-colors text-left">
                    <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-plus text-gray-300"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-white">Create new playlist</h4>
                        <p class="text-gray-400 text-sm">Make a new playlist with this song</p>
                    </div>
                </button>
                
                <div class="border-t border-gray-700 pt-3">
                    <p class="text-gray-400 text-sm mb-3">Add to existing playlist:</p>
                    
                    @if(count($userPlaylists) > 0)
                        <div class="max-h-60 overflow-y-auto space-y-2">
                            @foreach($userPlaylists as $playlist)
                            <button wire:click="addToPlaylist({{ $playlist['id'] }})" 
                                    class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 transition-colors text-left">
                                <img src="{{ $playlist['cover_image'] ?? 'https://picsum.photos/48/48?random=' . $playlist['id'] }}" 
                                     alt="{{ $playlist['name'] }}" 
                                     class="w-12 h-12 rounded-lg object-cover">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-medium text-white truncate">{{ $playlist['name'] }}</h4>
                                    <p class="text-gray-400 text-sm truncate">{{ $playlist['description'] ?? 'No description' }}</p>
                                </div>
                            </button>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 text-sm italic">No playlists yet. Create your first one above!</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
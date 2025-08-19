<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SoundWave') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Livewire Styles -->
    @livewireStyles
</head>
<body class="font-sans antialiased">
    <!-- Mobile Overlay -->
    <div x-data="sidebar" 
         x-show="open" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="close()"
         class="fixed inset-0 bg-black/50 z-30 lg:hidden"
         style="display: none;">
    </div>

    <!-- Sidebar -->
    <div x-data="sidebar" 
         class="sidebar"
         :class="{ 'open': open }">
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="flex items-center px-6 py-4 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="soundwave-bars">
                        <div class="soundwave-bar"></div>
                        <div class="soundwave-bar"></div>
                        <div class="soundwave-bar"></div>
                        <div class="soundwave-bar"></div>
                        <div class="soundwave-bar"></div>
                    </div>
                    <h1 class="text-2xl font-bold gradient-text">SoundWave</h1>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home w-5 h-5 mr-3"></i>
                    Home
                </a>
                
                <a href="{{ route('search') }}" class="nav-item {{ request()->routeIs('search') ? 'active' : '' }}">
                    <i class="fas fa-search w-5 h-5 mr-3"></i>
                    Search
                </a>
                
                <a href="{{ route('library') }}" class="nav-item {{ request()->routeIs('library') ? 'active' : '' }}">
                    <i class="fas fa-music w-5 h-5 mr-3"></i>
                    Your Library
                </a>
                
                <div class="pt-4 border-t border-white/10">
                    <a href="{{ route('playlists.create') }}" class="nav-item">
                        <i class="fas fa-plus w-5 h-5 mr-3"></i>
                        Create Playlist
                    </a>
                    
                    <a href="{{ route('songs.liked') }}" class="nav-item">
                        <i class="fas fa-heart w-5 h-5 mr-3"></i>
                        Liked Songs
                    </a>
                </div>
                
                <!-- User's Playlists -->
                <div class="pt-4">
                    <h3 class="text-sm font-medium text-white/60 mb-2 px-4">Your Playlists</h3>
                    <div class="space-y-1">
                        @auth
                            @foreach(auth()->user()->playlists()->take(10)->get() as $playlist)
                                <a href="{{ route('playlists.show', $playlist) }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded-lg transition-colors">
                                    {{ $playlist->name }}
                                </a>
                            @endforeach
                        @endauth
                    </div>
                </div>
            </nav>

            <!-- User Profile -->
            @auth
                <div class="px-4 py-4 border-t border-white/10">
                    <div class="flex items-center space-x-3">
                        <img src="{{ auth()->user()->avatar ?? '/default-avatar.png' }}" 
                             alt="{{ auth()->user()->name }}" 
                             class="w-10 h-10 rounded-full">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-white/60">{{ auth()->user()->premium ? 'Premium' : 'Free' }}</p>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-2 rounded-full hover:bg-white/10 transition-colors">
                                <i class="fas fa-ellipsis-h text-white/60"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute bottom-full right-0 mb-2 w-48 bg-gray-900 rounded-lg shadow-lg py-1 z-50"
                                 style="display: none;">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-white hover:bg-white/10">
                                    <i class="fas fa-user mr-2"></i>
                                    Profile
                                </a>
                                <a href="{{ route('settings') }}" class="block px-4 py-2 text-sm text-white hover:bg-white/10">
                                    <i class="fas fa-cog mr-2"></i>
                                    Settings
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-white hover:bg-white/10">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="sticky top-0 z-30 bg-black/20 backdrop-blur-xl border-b border-white/10">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile Menu Button -->
                <button x-data="sidebar" @click="toggle()" class="lg:hidden p-2 rounded-full hover:bg-white/10 transition-colors">
                    <i class="fas fa-bars text-white"></i>
                </button>

                <!-- Navigation Buttons -->
                <div class="hidden lg:flex items-center space-x-4">
                    <button onclick="history.back()" class="p-2 rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                        <i class="fas fa-chevron-left text-white"></i>
                    </button>
                    <button onclick="history.forward()" class="p-2 rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                        <i class="fas fa-chevron-right text-white"></i>
                    </button>
                </div>

                <!-- Search (if not on search page) -->
                @if(!request()->routeIs('search'))
                    <div class="flex-1 max-w-md mx-8" x-data="search">
                        <div class="relative">
                            <input type="text" 
                                   x-model="query" 
                                   @input.debounce.300ms="search()" 
                                   placeholder="Search songs, artists, albums..."
                                   class="search-input">
                            <i class="fas fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-white/60"></i>
                            
                            <!-- Search Results Dropdown -->
                            <div x-show="results.length > 0" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 class="absolute top-full left-0 right-0 mt-2 bg-gray-900 rounded-lg shadow-lg max-h-64 overflow-y-auto z-50"
                                 style="display: none;">
                                <template x-for="item in results.slice(0, 5)" :key="item.id">
                                    <a :href="item.url" class="block px-4 py-3 hover:bg-white/10 border-b border-white/10 last:border-b-0">
                                        <div class="flex items-center space-x-3">
                                            <img :src="item.image" :alt="item.title" class="w-10 h-10 rounded">
                                            <div>
                                                <p class="font-medium text-white" x-text="item.title"></p>
                                                <p class="text-sm text-white/60" x-text="item.subtitle"></p>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- User Menu -->
                @auth
                    <div class="flex items-center space-x-4">
                        @if(!auth()->user()->premium)
                            <a href="{{ route('premium') }}" class="px-4 py-2 bg-gradient-to-r from-soundwave-500 to-wave-500 text-white rounded-full text-sm font-medium hover:shadow-lg transition-all">
                                Upgrade to Premium
                            </a>
                        @endif
                        
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 p-2 rounded-full hover:bg-white/10 transition-colors">
                                <img src="{{ auth()->user()->avatar ?? '/default-avatar.png' }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="w-8 h-8 rounded-full">
                                <i class="fas fa-chevron-down text-white/60 text-xs"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 class="absolute top-full right-0 mt-2 w-48 bg-gray-900 rounded-lg shadow-lg py-1 z-50"
                                 style="display: none;">
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-white hover:bg-white/10">
                                    <i class="fas fa-user mr-2"></i>
                                    Profile
                                </a>
                                <a href="{{ route('settings') }}" class="block px-4 py-2 text-sm text-white hover:bg-white/10">
                                    <i class="fas fa-cog mr-2"></i>
                                    Settings
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-white hover:bg-white/10">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-white hover:text-white/80 transition-colors">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-white text-black rounded-full font-medium hover:bg-white/90 transition-colors">
                            Sign Up
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Page Content -->
        <main class="px-6 py-8">
            {{ $slot }}
        </main>
    </div>

    <!-- Bottom Music Player -->
    <div class="bottom-player">
        <div class="flex items-center justify-between h-full px-4">
            <!-- Currently Playing -->
            <div class="flex items-center space-x-4 flex-1">
                <div class="w-14 h-14 bg-gray-700 rounded-lg flex items-center justify-center">
                    <i class="fas fa-music text-white/60"></i>
                </div>
                <div>
                    <p class="now-playing-title text-white text-sm font-medium">Select a song</p>
                    <p class="now-playing-artist text-white/60 text-xs">Artist</p>
                </div>
                <button class="text-white/60 hover:text-white transition-colors">
                    <i class="fas fa-heart"></i>
                </button>
            </div>

            <!-- Player Controls -->
            <div class="flex flex-col items-center space-y-2 flex-1">
                <div class="flex items-center space-x-6">
                    <button class="text-white/60 hover:text-white transition-colors">
                        <i class="fas fa-random"></i>
                    </button>
                    <button class="player-prev text-white/60 hover:text-white transition-colors">
                        <i class="fas fa-step-backward"></i>
                    </button>
                    <button class="player-play-pause play-button">
                        <i class="fas fa-play text-white"></i>
                    </button>
                    <button class="player-next text-white/60 hover:text-white transition-colors">
                        <i class="fas fa-step-forward"></i>
                    </button>
                    <button class="text-white/60 hover:text-white transition-colors">
                        <i class="fas fa-redo"></i>
                    </button>
                </div>
                
                <div class="flex items-center space-x-2 w-full max-w-md">
                    <span class="current-time text-xs text-white/60">0:00</span>
                    <div class="progress-bar flex-1 cursor-pointer">
                        <div class="progress-fill" style="width: 0%"></div>
                    </div>
                    <span class="total-duration text-xs text-white/60">0:00</span>
                </div>
            </div>

            <!-- Volume -->
            <div class="flex items-center space-x-4 flex-1 justify-end">
                <button class="text-white/60 hover:text-white transition-colors">
                    <i class="fas fa-list"></i>
                </button>
                <button class="text-white/60 hover:text-white transition-colors">
                    <i class="fas fa-desktop"></i>
                </button>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-volume-up text-white/60"></i>
                    <input type="range" min="0" max="100" value="70" class="volume-slider">
                </div>
            </div>
        </div>
    </div>

    <!-- Livewire Scripts -->
    @livewireScripts
    
    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition 
             class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <div class="flex items-center space-x-2">
                <i class="fas fa-check"></i>
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="ml-4">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition 
             class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <div class="flex items-center space-x-2">
                <i class="fas fa-exclamation-triangle"></i>
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="ml-4">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif
</body>
</html>

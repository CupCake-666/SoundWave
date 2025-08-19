import './bootstrap';
import Alpine from 'alpinejs';
import { Howl, Howler } from 'howler';

// Make Alpine available globally
window.Alpine = Alpine;

// SoundWave Music Player
class SoundWavePlayer {
    constructor() {
        this.currentSong = null;
        this.sound = null;
        this.isPlaying = false;
        this.volume = 0.7;
        this.currentTime = 0;
        this.duration = 0;
        this.playlist = [];
        this.currentIndex = 0;
        this.repeat = false;
        this.shuffle = false;
        
        this.initializeEventListeners();
        this.setupVolumeControl();
    }
    
    initializeEventListeners() {
        // Play/Pause buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('.play-btn, .play-btn *')) {
                const songElement = e.target.closest('[data-song-id]');
                if (songElement) {
                    const songId = songElement.dataset.songId;
                    const songUrl = songElement.dataset.songUrl;
                    const songTitle = songElement.dataset.songTitle;
                    const artistName = songElement.dataset.artistName;
                    
                    this.playSong({
                        id: songId,
                        url: songUrl,
                        title: songTitle,
                        artist: artistName
                    });
                }
            }
            
            // Global play/pause toggle
            if (e.target.matches('.player-play-pause, .player-play-pause *')) {
                this.togglePlayPause();
            }
            
            // Next/Previous buttons
            if (e.target.matches('.player-next, .player-next *')) {
                this.nextSong();
            }
            
            if (e.target.matches('.player-prev, .player-prev *')) {
                this.previousSong();
            }
        });
        
        // Progress bar
        document.addEventListener('click', (e) => {
            if (e.target.matches('.progress-bar, .progress-bar *')) {
                this.seekTo(e);
            }
        });
    }
    
    playSong(song) {
        // Stop current song if playing
        if (this.sound) {
            this.sound.stop();
        }
        
        this.currentSong = song;
        
        // Create new Howl instance
        this.sound = new Howl({
            src: [song.url],
            html5: true,
            volume: this.volume,
            onplay: () => {
                this.isPlaying = true;
                this.updatePlayButton(true);
                this.startProgressUpdate();
            },
            onpause: () => {
                this.isPlaying = false;
                this.updatePlayButton(false);
            },
            onend: () => {
                this.isPlaying = false;
                this.updatePlayButton(false);
                this.nextSong();
            },
            onload: () => {
                this.duration = this.sound.duration();
                this.updateDuration();
            }
        });
        
        this.sound.play();
        this.updateNowPlaying();
        this.trackPlay(song.id);
    }
    
    togglePlayPause() {
        if (!this.sound) return;
        
        if (this.isPlaying) {
            this.sound.pause();
        } else {
            this.sound.play();
        }
    }
    
    nextSong() {
        if (this.playlist.length === 0) return;
        
        this.currentIndex = (this.currentIndex + 1) % this.playlist.length;
        this.playSong(this.playlist[this.currentIndex]);
    }
    
    previousSong() {
        if (this.playlist.length === 0) return;
        
        this.currentIndex = this.currentIndex > 0 ? this.currentIndex - 1 : this.playlist.length - 1;
        this.playSong(this.playlist[this.currentIndex]);
    }
    
    seekTo(event) {
        if (!this.sound) return;
        
        const progressBar = event.target.closest('.progress-bar');
        const rect = progressBar.getBoundingClientRect();
        const percent = (event.clientX - rect.left) / rect.width;
        const seekTime = this.duration * percent;
        
        this.sound.seek(seekTime);
        this.currentTime = seekTime;
        this.updateProgress();
    }
    
    setVolume(volume) {
        this.volume = volume;
        if (this.sound) {
            this.sound.volume(volume);
        }
        Howler.volume(volume);
    }
    
    setupVolumeControl() {
        const volumeSlider = document.querySelector('.volume-slider');
        if (volumeSlider) {
            volumeSlider.addEventListener('input', (e) => {
                this.setVolume(e.target.value / 100);
            });
        }
    }
    
    startProgressUpdate() {
        if (this.progressInterval) {
            clearInterval(this.progressInterval);
        }
        
        this.progressInterval = setInterval(() => {
            if (this.sound && this.isPlaying) {
                this.currentTime = this.sound.seek();
                this.updateProgress();
            }
        }, 1000);
    }
    
    updateProgress() {
        const progressFill = document.querySelector('.progress-fill');
        const currentTimeEl = document.querySelector('.current-time');
        
        if (progressFill && this.duration > 0) {
            const percent = (this.currentTime / this.duration) * 100;
            progressFill.style.width = `${percent}%`;
        }
        
        if (currentTimeEl) {
            currentTimeEl.textContent = this.formatTime(this.currentTime);
        }
    }
    
    updateDuration() {
        const durationEl = document.querySelector('.total-duration');
        if (durationEl) {
            durationEl.textContent = this.formatTime(this.duration);
        }
    }
    
    updateNowPlaying() {
        const titleEl = document.querySelector('.now-playing-title');
        const artistEl = document.querySelector('.now-playing-artist');
        
        if (titleEl && this.currentSong) {
            titleEl.textContent = this.currentSong.title;
        }
        
        if (artistEl && this.currentSong) {
            artistEl.textContent = this.currentSong.artist;
        }
    }
    
    updatePlayButton(isPlaying) {
        const playButtons = document.querySelectorAll('.player-play-pause');
        playButtons.forEach(btn => {
            const icon = btn.querySelector('i, svg');
            if (icon) {
                if (isPlaying) {
                    icon.className = 'fas fa-pause';
                } else {
                    icon.className = 'fas fa-play';
                }
            }
        });
    }
    
    formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }
    
    trackPlay(songId) {
        // Send play tracking to backend
        fetch('/api/track-play', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ song_id: songId })
        });
    }
}

// Alpine.js Components
document.addEventListener('alpine:init', () => {
    // Search Component
    Alpine.data('search', () => ({
        query: '',
        results: [],
        loading: false,
        
        async search() {
            if (this.query.length < 2) {
                this.results = [];
                return;
            }
            
            this.loading = true;
            
            try {
                const response = await fetch(`/api/search?q=${encodeURIComponent(this.query)}`);
                const data = await response.json();
                this.results = data;
            } catch (error) {
                console.error('Search error:', error);
            } finally {
                this.loading = false;
            }
        }
    }));
    
    // Playlist Component
    Alpine.data('playlist', (playlistId) => ({
        songs: [],
        loading: false,
        
        async addSong(songId) {
            try {
                const response = await fetch(`/api/playlists/${playlistId}/songs`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ song_id: songId })
                });
                
                if (response.ok) {
                    this.loadSongs();
                }
            } catch (error) {
                console.error('Add song error:', error);
            }
        },
        
        async removeSong(songId) {
            try {
                const response = await fetch(`/api/playlists/${playlistId}/songs/${songId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    this.loadSongs();
                }
            } catch (error) {
                console.error('Remove song error:', error);
            }
        },
        
        async loadSongs() {
            this.loading = true;
            
            try {
                const response = await fetch(`/api/playlists/${playlistId}/songs`);
                const data = await response.json();
                this.songs = data;
            } catch (error) {
                console.error('Load songs error:', error);
            } finally {
                this.loading = false;
            }
        }
    }));
    
    // Like Component
    Alpine.data('likeButton', (songId, initialLiked = false) => ({
        liked: initialLiked,
        loading: false,
        
        async toggle() {
            this.loading = true;
            
            try {
                const response = await fetch(`/api/songs/${songId}/like`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    this.liked = !this.liked;
                }
            } catch (error) {
                console.error('Like error:', error);
            } finally {
                this.loading = false;
            }
        }
    }));
    
    // Follow Component
    Alpine.data('followButton', (type, id, initialFollowing = false) => ({
        following: initialFollowing,
        loading: false,
        
        async toggle() {
            this.loading = true;
            
            try {
                const response = await fetch(`/api/${type}/${id}/follow`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    this.following = !this.following;
                }
            } catch (error) {
                console.error('Follow error:', error);
            } finally {
                this.loading = false;
            }
        }
    }));
    
    // Sidebar Component
    Alpine.data('sidebar', () => ({
        open: false,
        
        toggle() {
            this.open = !this.open;
        },
        
        close() {
            this.open = false;
        }
    }));
});

// Initialize player when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.soundWavePlayer = new SoundWavePlayer();
});

// Start Alpine
Alpine.start();

// Service Worker for offline functionality
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((registration) => {
                console.log('SW registered: ', registration);
            })
            .catch((registrationError) => {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

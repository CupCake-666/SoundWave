# 🎵 SoundWave - Modern Music Streaming Platform

SoundWave is a Spotify-inspired music streaming platform built with Laravel, Livewire, and Tailwind CSS. It features a modern glass-morphism design with wave animations and a full music streaming experience.

## ✨ Features

### 🎵 Music Features
- **Audio Streaming**: High-quality music playback with progress tracking
- **100+ Copyright-Free Songs**: Pre-loaded with diverse music collection
- **Artist Profiles**: Comprehensive artist pages with bios and discography
- **Album Management**: Full album browsing and organization
- **Playlist Creation**: Custom playlists with drag-and-drop functionality
- **Smart Search**: Real-time search across songs, artists, albums, and playlists

### 🎨 Modern UI/UX
- **Spotify-Inspired Design**: Familiar interface with SoundWave personality
- **Glass-morphism Effects**: Modern translucent design elements
- **Wave Animations**: Custom SoundWave logo with animated sound bars
- **Responsive Design**: Mobile-first approach with tablet and desktop support
- **Dark Theme**: Eye-friendly dark interface with gradient accents

### 👥 Social Features
- **Follow Artists**: Stay updated with favorite artists
- **Like Songs**: Build your personal music library
- **User Profiles**: Personalized user pages
- **Playlist Sharing**: Share and discover community playlists
- **Play History**: Track your listening habits

### 🎯 Advanced Features
- **Real-time Player**: Background music playback with full controls
- **Genre Browsing**: Explore music by categories
- **Trending Music**: Discover popular and trending songs
- **Recently Played**: Quick access to your recent music
- **Premium Features**: Enhanced experience for premium users

## 🚀 Technology Stack

- **Backend**: Laravel 10 with PHP 8.2
- **Frontend**: Livewire 3, Alpine.js, Tailwind CSS
- **Database**: MySQL 8.0 with Redis caching
- **Audio**: Howler.js for audio playback
- **Containerization**: Docker with Docker Compose
- **Build Tools**: Vite for asset compilation

## 📦 Installation & Setup

### Prerequisites
- Docker and Docker Compose
- Git

### Quick Start

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd soundwave
   ```

2. **Start the application**
   ```bash
   docker-compose up -d
   ```

3. **Install dependencies**
   ```bash
   docker exec soundwave-app composer install
   docker exec soundwave-node npm install
   ```

4. **Setup environment**
   ```bash
   docker exec soundwave-app cp .env.example .env
   docker exec soundwave-app php artisan key:generate
   ```

5. **Run migrations and seed data**
   ```bash
   docker exec soundwave-app php artisan migrate
   docker exec soundwave-app php artisan db:seed
   ```

6. **Start the development server**
   ```bash
   docker exec soundwave-node npm run dev
   ```

7. **Access the application**
   - Web App: http://localhost:8000
   - Database: localhost:3306 (user: root, password: password)
   - Redis: localhost:6379

## 🎵 Sample Music Collection

The platform comes pre-loaded with 100+ copyright-free songs across various genres:

### 🎼 Genres Available
- **Electronic**: Digital Dawn, Neon Nights, Circuit Dreams
- **Rock**: Midnight Drive, City Lights, Thunder Storm
- **Hip Hop**: Beat Drop, Urban Flow, Street Wisdom
- **Classical**: Morning Symphony, String Quartet, Piano Sonata
- **Pop**: Sunshine Day, Dancing Queen, Feel Good
- **Jazz**: Jazz Night, Blue Note, Smooth Jazz
- **Blues**: Blues Highway, Blue Monday, Piano Blues
- **Folk**: Folk Tale, Acoustic Dream, Country Road
- **Ambient**: Peaceful Mind, Calm Waters, Meditation
- **World**: World Beat, Ethnic Sounds, Traditional Dance

### 🎤 Featured Artists
- The Audio Collective (Electronic/Ambient)
- Digital Harmony (Electronic/Chill)
- Open Source Orchestra (Classical)
- Free Beat Society (Hip Hop)
- Indie Sound Lab (Alternative Rock)
- Jazz Fusion Collective (Jazz)
- And many more!

## 🔧 Development

### File Structure
```
soundwave/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   └── Livewire/           # Livewire components
├── database/
│   ├── migrations/         # Database schema
│   └── seeders/           # Sample data
├── resources/
│   ├── css/               # Tailwind styles
│   ├── js/                # Alpine.js and audio player
│   └── views/             # Blade templates
├── routes/
│   ├── web.php            # Web routes
│   └── api.php            # API routes
└── public/                # Static assets
```

### Key Features Implementation

#### 🎵 Audio Player
- Built with Howler.js for cross-browser compatibility
- Supports streaming and progressive download
- Real-time progress tracking and seeking
- Volume control and playback history

#### 🎨 UI Components
- Custom Tailwind classes for SoundWave branding
- Reusable Alpine.js components
- Responsive grid layouts
- Interactive hover effects and animations

#### 📊 Database Design
- Optimized relationships between users, artists, albums, songs
- Efficient querying with proper indexing
- Social features with like and follow systems
- Play tracking and analytics

## 🔑 Default Accounts

After seeding, you can login with:

- **Admin**: admin@soundwave.com / password
- **Users**: user1@soundwave.com to user20@soundwave.com / password
- **Artists**: Various artist accounts with their band names

## 🎯 API Endpoints

### Music Playback
- `POST /api/track-play` - Track song plays
- `POST /api/songs/{song}/like` - Like/unlike songs

### Social Features
- `POST /api/artists/{artist}/follow` - Follow artists
- `POST /api/users/{user}/follow` - Follow users
- `POST /api/playlists/{playlist}/follow` - Follow playlists

### Search & Discovery
- `GET /api/search?q={query}` - Global search
- `GET /api/playlists/{playlist}/songs` - Playlist tracks

## 🎨 Customization

### Brand Colors
The SoundWave brand uses a dual-color gradient system:
- Primary: Blue gradient (`soundwave-*` classes)
- Secondary: Purple gradient (`wave-*` classes)
- Combined: Multi-color gradients for special elements

### Audio Sources
Add your own music by:
1. Placing audio files in `storage/app/public/music/`
2. Adding cover images to `storage/app/public/covers/`
3. Creating database entries via seeder or admin interface

## 🚀 Production Deployment

1. **Environment Setup**
   ```bash
   cp .env.example .env
   # Configure production database and Redis
   ```

2. **Build Assets**
   ```bash
   npm run build
   ```

3. **Optimize Laravel**
   ```bash
   php artisan optimize
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## 📝 License

This project is open-sourced software licensed under the MIT license.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📧 Support

For support and questions, please open an issue in the repository.

---

**SoundWave** - Where music meets technology 🎵✨

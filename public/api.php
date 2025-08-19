<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    $host = getenv('DB_HOST') ?: 'soundwave-db';
    $db = getenv('DB_DATABASE') ?: 'soundwave';
    $user = getenv('DB_USERNAME') ?: 'root';
    $pass = getenv('DB_PASSWORD') ?: 'password';
    
    $dsn = "mysql:host=$host;dbname=$db";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $endpoint = $_GET['endpoint'] ?? '';
    
    switch ($endpoint) {
        case 'songs':
            $stmt = $pdo->query("
                SELECT s.*, a.name as artist_name, al.title as album_title, al.cover_url 
                FROM songs s 
                LEFT JOIN artists a ON s.artist_id = a.id 
                LEFT JOIN albums al ON s.album_id = al.id 
                ORDER BY s.id
            ");
            $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $songs]);
            break;
            
        case 'artists':
            $stmt = $pdo->query("SELECT * FROM artists ORDER BY name");
            $artists = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $artists]);
            break;
            
        case 'albums':
            $stmt = $pdo->query("
                SELECT al.*, a.name as artist_name 
                FROM albums al 
                LEFT JOIN artists a ON al.artist_id = a.id 
                ORDER BY al.title
            ");
            $albums = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $albums]);
            break;
            
        case 'playlists':
            $stmt = $pdo->query("
                SELECT p.*, u.name as user_name 
                FROM playlists p 
                LEFT JOIN users u ON p.user_id = u.id 
                ORDER BY p.name
            ");
            $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $playlists]);
            break;
            
        case 'search':
            $query = $_GET['q'] ?? '';
            if ($query) {
                $search = "%$query%";
                $stmt = $pdo->prepare("
                    SELECT 'song' as type, s.id, s.title as name, a.name as artist_name, al.cover_url as image_url
                    FROM songs s 
                    LEFT JOIN artists a ON s.artist_id = a.id 
                    LEFT JOIN albums al ON s.album_id = al.id
                    WHERE s.title LIKE ? OR a.name LIKE ?
                    UNION
                    SELECT 'artist' as type, a.id, a.name, NULL as artist_name, a.image_url
                    FROM artists a 
                    WHERE a.name LIKE ?
                    UNION
                    SELECT 'album' as type, al.id, al.title as name, a.name as artist_name, al.cover_url as image_url
                    FROM albums al 
                    LEFT JOIN artists a ON al.artist_id = a.id
                    WHERE al.title LIKE ?
                    LIMIT 20
                ");
                $stmt->execute([$search, $search, $search, $search]);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode(['success' => true, 'data' => $results]);
            } else {
                echo json_encode(['success' => false, 'error' => 'No search query provided']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'error' => 'Invalid endpoint']);
            break;
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>

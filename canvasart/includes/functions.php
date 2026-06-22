<?php
/**
 * CanvasArt Gallery - Helper Functions
 * includes/functions.php
 */

// ── Sanitize output to prevent XSS ──────────────────────────
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// ── Get all categories ───────────────────────────────────────
function getCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll();
}

// ── Get featured artworks for homepage ──────────────────────
function getFeaturedArtworks($pdo, $limit = 6) {
    $stmt = $pdo->prepare(
        "SELECT a.*, c.name AS category_name
         FROM artworks a
         JOIN categories c ON a.category_id = c.id
         WHERE a.is_featured = 1 AND a.status = 'active'
         ORDER BY a.created_at DESC
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ── Get artworks with optional search/category/pagination ───
function getArtworks($pdo, $search = '', $categoryId = 0, $page = 1, $perPage = 9) {
    $offset = ($page - 1) * $perPage;
    $params = [];

    $where = "WHERE a.status = 'active'";
    if (!empty($search)) {
        $where .= " AND (a.title LIKE :search OR a.artist_name LIKE :search)";
        $params[':search'] = "%$search%";
    }
    if ($categoryId > 0) {
        $where .= " AND a.category_id = :cat_id";
        $params[':cat_id'] = $categoryId;
    }

    // Count total rows for pagination
    $countSql = "SELECT COUNT(*) FROM artworks a $where";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    // Fetch page of artworks
    $sql = "SELECT a.*, c.name AS category_name
            FROM artworks a
            JOIN categories c ON a.category_id = c.id
            $where
            ORDER BY a.created_at DESC
            LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit',  (int)$perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset,  PDO::PARAM_INT);
    $stmt->execute();
    $artworks = $stmt->fetchAll();

    return [
        'artworks'   => $artworks,
        'total'      => $total,
        'totalPages' => (int)ceil($total / $perPage),
        'page'       => $page,
    ];
}

// ── Get single artwork by ID ─────────────────────────────────
function getArtworkById($pdo, $id) {
    $stmt = $pdo->prepare(
        "SELECT a.*, c.name AS category_name
         FROM artworks a
         JOIN categories c ON a.category_id = c.id
         WHERE a.id = :id AND a.status = 'active'"
    );
    $stmt->execute([':id' => (int)$id]);
    return $stmt->fetch();
}

// ── Upload an artwork image ──────────────────────────────────
function uploadImage($file) {
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5 MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error code: ' . $file['error']];
    }
    if (!in_array($file['type'], $allowed)) {
        return ['success' => false, 'error' => 'Only JPG, PNG, WEBP, GIF images are allowed.'];
    }
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'Image must be under 5 MB.'];
    }

    // Unique filename to prevent overwrites
    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('art_', true) . '.' . strtolower($ext);
    $dest     = UPLOAD_DIR . $filename;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'error' => 'Could not save the uploaded file.'];
    }

    return ['success' => true, 'filename' => $filename];
}

// ── Redirect helper ──────────────────────────────────────────
function redirect($url) {
    header("Location: $url");
    exit;
}

// ── Flash message helpers (stored in session) ────────────────
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── Build artwork image URL (fallback to placeholder) ────────
function artworkImg($filename) {
    $path = UPLOAD_DIR . $filename;
    if ($filename && file_exists($path)) {
        return UPLOAD_URL . e($filename);
    }
    // Generic placeholder gradient (data URI) – no external dependency
    return 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="%23e8e0d5"/><stop offset="1" stop-color="%23c9b99a"/></linearGradient></defs><rect width="800" height="600" fill="url(%23g)"/><text x="400" y="310" font-family="Georgia" font-size="28" fill="%23888" text-anchor="middle">No Image</text></svg>';
}
?>
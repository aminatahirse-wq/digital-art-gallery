<?php
/**
 * CanvasArt Gallery - Database Configuration
 * includes/db.php
 *
 * Edit the constants below to match your XAMPP setup.
 * Default XAMPP credentials: root / (no password)
 */

// ── Database credentials ────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');              // XAMPP default has no password
define('DB_NAME', 'canvasart_gallery');

// ── Site URL (no trailing slash) ────────────────────────────
define('SITE_URL', 'http://localhost/canvasart');

// ── Upload settings ─────────────────────────────────────────
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/canvasart/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// ── Create PDO connection ────────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Show a friendly error (hide details in production)
    die('<div style="font-family:sans-serif;padding:2rem;color:#c00;">
            <h2>Database Connection Failed</h2>
            <p>' . htmlspecialchars($e->getMessage()) . '</p>
            <p>Please check your credentials in <code>includes/db.php</code>
               and make sure XAMPP MySQL is running.</p>
         </div>');
}
?>
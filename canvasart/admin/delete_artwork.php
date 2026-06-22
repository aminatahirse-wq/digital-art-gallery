<?php
/**
 * CanvasArt Gallery — Admin: Delete Artwork
 * admin/delete_artwork.php
 */
require_once 'includes/auth.php';
require_once '../includes/db.php';

// Get artwork ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // First, get the image filename to delete it from uploads folder
    $stmt = $pdo->prepare("SELECT image FROM artworks WHERE id = ?");
    $stmt->execute([$id]);
    $artwork = $stmt->fetch();
    
    if ($artwork) {
        // Delete the image file from uploads folder
        $imagePath = '../uploads/' . $artwork['image'];
        if (file_exists($imagePath) && !empty($artwork['image'])) {
            unlink($imagePath); // This deletes the image file
        }
        
        // Delete the artwork from database
        $stmt = $pdo->prepare("DELETE FROM artworks WHERE id = ?");
        $stmt->execute([$id]);
        
        // Set success message
        session_start();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Artwork deleted successfully!'];
    } else {
        session_start();
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Artwork not found.'];
    }
}

// Redirect back to artworks page
header('Location: artworks.php');
exit;
?>
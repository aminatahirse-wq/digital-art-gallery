<?php
/**
 * CanvasArt Gallery — Admin: Edit Artwork
 * admin/edit_artwork.php
 */
require_once 'includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get artwork data
$stmt = $pdo->prepare("SELECT * FROM artworks WHERE id = ?");
$stmt->execute([$id]);
$artwork = $stmt->fetch();

if (!$artwork) {
    header('Location: artworks.php');
    exit;
}

$categories = getCategories($pdo);
$errors = [];
$formData = $artwork;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update form data
    $formData['title'] = trim($_POST['title'] ?? '');
    $formData['artist_name'] = trim($_POST['artist_name'] ?? '');
    $formData['category_id'] = (int)($_POST['category_id'] ?? 0);
    $formData['description'] = trim($_POST['description'] ?? '');
    $formData['medium'] = trim($_POST['medium'] ?? '');
    $formData['dimensions'] = trim($_POST['dimensions'] ?? '');
    $formData['year_created'] = trim($_POST['year_created'] ?? '');
    $formData['price'] = trim($_POST['price'] ?? 0);
    $formData['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $formData['status'] = $_POST['status'] ?? 'active';
    
    // Validate
    if (empty($formData['title'])) $errors[] = 'Title is required';
    if (empty($formData['artist_name'])) $errors[] = 'Artist name is required';
    if (empty($formData['category_id'])) $errors[] = 'Category is required';
    
    // Handle image upload if new image selected
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadImage($_FILES['image']);
        if ($upload['success']) {
            // Delete old image
            $oldImage = '../uploads/' . $artwork['image'];
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
            $formData['image'] = $upload['filename'];
        } else {
            $errors[] = $upload['error'];
        }
    } else {
        $formData['image'] = $artwork['image'];
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE artworks SET 
                title = ?, artist_name = ?, category_id = ?, description = ?,
                medium = ?, dimensions = ?, year_created = ?, price = ?,
                image = ?, is_featured = ?, status = ?
            WHERE id = ?"
        );
        $stmt->execute([
            $formData['title'], $formData['artist_name'], $formData['category_id'],
            $formData['description'], $formData['medium'], $formData['dimensions'],
            $formData['year_created'], $formData['price'], $formData['image'],
            $formData['is_featured'], $formData['status'], $id
        ]);
        
        session_start();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Artwork updated successfully!'];
        header('Location: artworks.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Artwork</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>
<div class="admin-main">
    <header class="admin-header">
        <h1>Edit Artwork</h1>
        <a href="artworks.php" class="btn btn-outline">← Back</a>
    </header>
    <main class="admin-content">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error"><?= implode('<br>', $errors) ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-card">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Title *</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($formData['title']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Artist Name *</label>
                        <input type="text" name="artist_name" value="<?= htmlspecialchars($formData['artist_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $formData['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Year Created</label>
                        <input type="number" name="year_created" value="<?= htmlspecialchars($formData['year_created']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Medium</label>
                        <input type="text" name="medium" value="<?= htmlspecialchars($formData['medium']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Dimensions</label>
                        <input type="text" name="dimensions" value="<?= htmlspecialchars($formData['dimensions']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" name="price" value="<?= htmlspecialchars($formData['price']) ?>" step="0.01">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="active" <?= $formData['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $formData['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description" rows="5"><?= htmlspecialchars($formData['description']) ?></textarea>
                    </div>
                    <div class="form-group full">
                        <label>
                            <input type="checkbox" name="is_featured" value="1" <?= $formData['is_featured'] ? 'checked' : '' ?>>
                            Feature on homepage
                        </label>
                    </div>
                    <div class="form-group full">
                        <label>Current Image</label>
                        <?php if ($artwork['image'] && file_exists('../uploads/' . $artwork['image'])): ?>
                            <img src="../uploads/<?= $artwork['image'] ?>" style="max-width: 200px; margin-bottom: 10px;">
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*">
                        <small>Leave empty to keep current image</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Artwork</button>
            </div>
        </form>
    </main>
</div>
<script src="assets/js/admin.js"></script>
</body>
</html>
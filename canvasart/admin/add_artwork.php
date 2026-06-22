<?php
/**
 * CanvasArt Gallery — Admin: Add Artwork
 * admin/add_artwork.php
 */
require_once 'includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$errors  = [];
$success = '';
$categories = getCategories($pdo);

$formData = [
    'title'       => '',
    'artist_name' => '',
    'category_id' => '',
    'description' => '',
    'medium'      => '',
    'dimensions'  => '',
    'year_created'=> '',
    'price'       => '',
    'is_featured' => 0,
    'status'      => 'active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect & sanitize
    foreach ($formData as $key => $_) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }
    $formData['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;

    // Validate required fields
    if (empty($formData['title']))       $errors[] = 'Artwork title is required.';
    if (empty($formData['artist_name'])) $errors[] = 'Artist name is required.';
    if (empty($formData['category_id'])) $errors[] = 'Please select a category.';

    // Handle image upload
    $imageFilename = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadImage($_FILES['image']);
        if ($upload['success']) {
            $imageFilename = $upload['filename'];
        } else {
            $errors[] = $upload['error'];
        }
    } else {
        $errors[] = 'Please upload an artwork image.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO artworks (title, artist_name, category_id, description, medium, dimensions,
                                   year_created, price, image, is_featured, status)
             VALUES (:title, :artist, :cat, :desc, :medium, :dims, :year, :price, :img, :feat, :status)"
        );
        $stmt->execute([
            ':title'  => $formData['title'],
            ':artist' => $formData['artist_name'],
            ':cat'    => $formData['category_id'],
            ':desc'   => $formData['description'],
            ':medium' => $formData['medium'],
            ':dims'   => $formData['dimensions'],
            ':year'   => $formData['year_created'] ?: null,
            ':price'  => $formData['price'] ?: 0,
            ':img'    => $imageFilename,
            ':feat'   => $formData['is_featured'],
            ':status' => $formData['status'],
        ]);
        session_start();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Artwork "' . $formData['title'] . '" added successfully!'];
        header('Location: artworks.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Artwork — Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>
<div class="admin-main">
  <header class="admin-header">
    <div style="display:flex;align-items:center;gap:1rem">
      <button class="menu-toggle" id="menuToggle">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <h1>Add New Artwork</h1>
    </div>
    <a href="artworks.php" class="btn btn-outline btn-sm">← Back to Artworks</a>
  </header>

  <main class="admin-content">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="add_artwork.php" enctype="multipart/form-data">
      <div class="form-card">
        <p class="form-section-title">Basic Information</p>
        <div class="form-grid">
          <div class="form-group">
            <label>Artwork Title <span>*</span></label>
            <input type="text" name="title" value="<?= htmlspecialchars($formData['title']) ?>" placeholder="e.g. Golden Horizon" required>
          </div>
          <div class="form-group">
            <label>Artist Name <span>*</span></label>
            <input type="text" name="artist_name" value="<?= htmlspecialchars($formData['artist_name']) ?>" placeholder="e.g. Elena Vasquez" required>
          </div>
          <div class="form-group">
            <label>Category <span>*</span></label>
            <select name="category_id" required>
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $formData['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Year Created</label>
            <input type="number" name="year_created" value="<?= htmlspecialchars($formData['year_created']) ?>" placeholder="<?= date('Y') ?>" min="1000" max="<?= date('Y') ?>">
          </div>
          <div class="form-group">
            <label>Medium</label>
            <input type="text" name="medium" value="<?= htmlspecialchars($formData['medium']) ?>" placeholder="e.g. Oil on Canvas">
          </div>
          <div class="form-group">
            <label>Dimensions</label>
            <input type="text" name="dimensions" value="<?= htmlspecialchars($formData['dimensions']) ?>" placeholder="e.g. 24×36 inches">
          </div>
          <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" value="<?= htmlspecialchars($formData['price']) ?>" placeholder="0" min="0" step="0.01">
          </div>
          <div class="form-group" style="display:flex;flex-direction:column;justify-content:flex-end">
            <label>Status</label>
            <select name="status">
              <option value="active"   <?= $formData['status'] === 'active'   ? 'selected' : '' ?>>Active (Visible)</option>
              <option value="inactive" <?= $formData['status'] === 'inactive' ? 'selected' : '' ?>>Inactive (Hidden)</option>
            </select>
          </div>
          <div class="form-group full">
            <label>Description</label>
            <textarea name="description" placeholder="Describe the artwork, its inspiration, technique…"><?= htmlspecialchars($formData['description']) ?></textarea>
          </div>
          <div class="form-group full">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
              <input type="checkbox" name="is_featured" value="1" <?= $formData['is_featured'] ? 'checked' : '' ?>>
              Feature this artwork on the homepage
            </label>
          </div>
        </div>

        <p class="form-section-title">Artwork Image</p>
        <div style="display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap">
          <label for="img-input" style="cursor:pointer">
            <div class="img-preview-box" id="imgPreviewBox">
              <span>Click to upload<br>JPG, PNG, WEBP<br>Max 5MB</span>
            </div>
          </label>
          <div>
            <input type="file" id="img-input" name="image" accept="image/*" style="display:none" onchange="previewImg(this)">
            <p class="form-help">Recommended: at least 800×600px, landscape orientation.</p>
            <label for="img-input" class="btn btn-outline" style="margin-top:.5rem;cursor:pointer">Choose File</label>
          </div>
        </div>

        <div style="display:flex;gap:1rem;margin-top:2rem">
          <button type="submit" class="btn btn-primary">Save Artwork</button>
          <a href="artworks.php" class="btn btn-outline">Cancel</a>
        </div>
      </div>
    </form>
  </main>
</div>

<script src="assets/js/admin.js"></script>
<script>
function previewImg(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      const box = document.getElementById('imgPreviewBox');
      box.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
</body>
</html>
<?php
/**
 * CanvasArt Gallery — Admin: All Artworks
 * admin/artworks.php
 */
require_once 'includes/auth.php';
require_once '../includes/db.php';

// Handle flash message
session_start();
$flash = null;
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Search / Filter
$search = trim($_GET['search'] ?? '');
$params = [];
$where  = '';
if ($search) {
    $where = "WHERE a.title LIKE :s OR a.artist_name LIKE :s";
    $params[':s'] = "%$search%";
}

$artworks = $pdo->prepare(
  "SELECT a.*, c.name AS cat
   FROM artworks a
   JOIN categories c ON a.category_id = c.id
   $where
   ORDER BY a.created_at DESC"
);
$artworks->execute($params);
$artworks = $artworks->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artworks — Admin</title>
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
      <h1>All Artworks (<?= count($artworks) ?>)</h1>
    </div>
    <div class="header-actions">
      <a href="add_artwork.php" class="btn btn-primary btn-sm">+ Add Artwork</a>
    </div>
  </header>

  <main class="admin-content">
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?> flash-alert">
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>

    <div class="table-card">
      <div class="table-card-header">
        <h2>Manage Artworks</h2>
        <!-- Search form -->
        <form method="GET" action="artworks.php">
          <div class="table-search">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search artworks…">
          </div>
        </form>
      </div>
      <table>
        <thead>
          <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Artist</th>
            <th>Category</th>
            <th>Year</th>
            <th>Price</th>
            <th>Featured</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($artworks)): ?>
            <tr>
              <td colspan="9" style="text-align:center;padding:3rem;color:#9CA3AF">
                <?= $search ? 'No artworks match "' . htmlspecialchars($search) . '".' : 'No artworks yet.' ?>
                <br><a href="add_artwork.php" style="color:var(--primary)">Add the first one →</a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($artworks as $art): ?>
              <tr>
                <td>
                  <?php $imgFile = '../uploads/' . $art['image']; ?>
                  <?php if ($art['image'] && file_exists($imgFile)): ?>
                    <img class="table-img" src="<?= $imgFile ?>" alt="">
                  <?php else: ?>
                    <div class="table-img" style="background:#F3F4F6;display:flex;align-items:center;justify-content:center">🖼️</div>
                  <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($art['title']) ?></strong></td>
                <td><?= htmlspecialchars($art['artist_name']) ?></td>
                <td><span class="badge badge-gold"><?= htmlspecialchars($art['cat']) ?></span></td>
                <td><?= $art['year_created'] ?: '—' ?></td>
                <td><?= $art['price'] > 0 ? '$' . number_format($art['price'], 0) : '—' ?></td>
                <td><?= $art['is_featured'] ? '<span class="badge badge-success">Yes</span>' : '<span class="badge">No</span>' ?></td>
                <td><?= $art['status'] === 'active'
                      ? '<span class="badge badge-success">Active</span>'
                      : '<span class="badge badge-danger">Inactive</span>' ?>
                </td>
                <td>
                  <div style="display:flex;gap:.4rem">
                    <a href="../artwork.php?id=<?= $art['id'] ?>" target="_blank" class="btn btn-outline btn-sm" title="Preview">👁</a>
                    <a href="edit_artwork.php?id=<?= $art['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                    <a href="delete_artwork.php?id=<?= $art['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete \'<?= addslashes($art['title']) ?>\'?')">
                      Delete
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<script src="assets/js/admin.js"></script>
</body>
</html>
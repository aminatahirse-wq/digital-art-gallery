<?php
/**
 * CanvasArt Gallery — Admin Dashboard
 * admin/dashboard.php
 */
require_once 'includes/auth.php';
require_once '../includes/db.php';

// ── Stats ────────────────────────────────────────────────────
$totalArtworks  = $pdo->query("SELECT COUNT(*) FROM artworks")->fetchColumn();
$totalCategories= $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalMessages  = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$unreadMessages = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

// Recent artworks (last 5)
$recentArtworks = $pdo->query(
  "SELECT a.*, c.name AS cat FROM artworks a
   JOIN categories c ON a.category_id = c.id
   ORDER BY a.created_at DESC LIMIT 5"
)->fetchAll();

// Recent messages (last 5)
$recentMessages = $pdo->query(
  "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

$pageTitle = 'Dashboard — Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="admin-main">
  <!-- Header -->
  <header class="admin-header">
    <div style="display:flex;align-items:center;gap:1rem">
      <button class="menu-toggle" id="menuToggle">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
      <h1>Dashboard</h1>
    </div>
    <div class="header-actions">
      <a href="add_artwork.php" class="btn btn-primary btn-sm">+ Add Artwork</a>
      <div class="admin-user">
        <div class="admin-user-avatar"><?= strtoupper(substr($adminUser, 0, 1)) ?></div>
        <?= htmlspecialchars($adminUser) ?>
      </div>
    </div>
  </header>

  <!-- Content -->
  <main class="admin-content">

    <!-- Stats Row -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon gold">🖼️</div>
        <div>
          <div class="stat-value"><?= $totalArtworks ?></div>
          <div class="stat-label">Total Artworks</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">🏷️</div>
        <div>
          <div class="stat-value"><?= $totalCategories ?></div>
          <div class="stat-label">Categories</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue">✉️</div>
        <div>
          <div class="stat-value"><?= $totalMessages ?></div>
          <div class="stat-label">Messages</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon purple">🔔</div>
        <div>
          <div class="stat-value"><?= $unreadMessages ?></div>
          <div class="stat-label">Unread Messages</div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div style="display:flex;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap">
      <a href="add_artwork.php"  class="btn btn-primary">+ Add Artwork</a>
      <a href="artworks.php"     class="btn btn-outline">Manage Artworks</a>
      <a href="categories.php"   class="btn btn-outline">Manage Categories</a>
      <a href="messages.php"     class="btn btn-outline">View Messages</a>
      <a href="../index.php" target="_blank" class="btn btn-outline">View Site ↗</a>
    </div>

    <!-- Recent Artworks Table -->
    <div class="table-card" style="margin-bottom:1.5rem">
      <div class="table-card-header">
        <h2>Recent Artworks</h2>
        <a href="artworks.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <table>
        <thead>
          <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Artist</th>
            <th>Category</th>
            <th>Featured</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentArtworks)): ?>
            <tr><td colspan="6" style="text-align:center;padding:2rem;color:#9CA3AF">No artworks yet. <a href="add_artwork.php" style="color:var(--primary)">Add one →</a></td></tr>
          <?php else: ?>
            <?php foreach ($recentArtworks as $art): ?>
              <tr>
                <td>
                  <?php
                  $imgSrc = '../uploads/' . htmlspecialchars($art['image']);
                  if (!file_exists('../uploads/' . $art['image'])):
                  ?>
                    <div class="table-img" style="background:#F3F4F6;display:flex;align-items:center;justify-content:center;font-size:1.2rem">🖼️</div>
                  <?php else: ?>
                    <img class="table-img" src="<?= $imgSrc ?>" alt="">
                  <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($art['title']) ?></strong></td>
                <td><?= htmlspecialchars($art['artist_name']) ?></td>
                <td><span class="badge badge-gold"><?= htmlspecialchars($art['cat']) ?></span></td>
                <td><?= $art['is_featured'] ? '<span class="badge badge-success">Yes</span>' : '<span class="badge">No</span>' ?></td>
                <td style="display:flex;gap:.4rem">
                  <a href="edit_artwork.php?id=<?= $art['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                  <a href="delete_artwork.php?id=<?= $art['id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete this artwork?')">Del</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Recent Messages Table -->
    <div class="table-card">
      <div class="table-card-header">
        <h2>Recent Messages</h2>
        <a href="messages.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <table>
        <thead>
          <tr>
            <th>From</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentMessages)): ?>
            <tr><td colspan="5" style="text-align:center;padding:2rem;color:#9CA3AF">No messages yet.</td></tr>
          <?php else: ?>
            <?php foreach ($recentMessages as $msg): ?>
              <tr>
                <td><strong><?= htmlspecialchars($msg['name']) ?></strong></td>
                <td><?= htmlspecialchars($msg['email']) ?></td>
                <td><?= htmlspecialchars($msg['subject'] ?: '—') ?></td>
                <td><?= date('M j, Y', strtotime($msg['created_at'])) ?></td>
                <td><?= $msg['is_read']
                      ? '<span class="badge badge-success">Read</span>'
                      : '<span class="badge badge-warning">Unread</span>' ?>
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
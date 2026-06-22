<?php
/**
 * CanvasArt Gallery — Gallery Page
 * gallery.php
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// ── Read GET parameters ──────────────────────────────────────
$search     = trim($_GET['search']   ?? '');
$categoryId = (int)($_GET['category'] ?? 0);
$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 9;

// ── Fetch data ───────────────────────────────────────────────
$result     = getArtworks($pdo, $search, $categoryId, $page, $perPage);
$artworks   = $result['artworks'];
$total      = $result['total'];
$totalPages = $result['totalPages'];
$categories = getCategories($pdo);
$pageTitle  = 'Gallery — CanvasArt';

// Build base URL for pagination links
$baseQuery  = http_build_query(array_filter([
  'search'   => $search,
  'category' => $categoryId ?: null,
]));
function paginationUrl($p, $base) {
    return 'gallery.php?' . ($base ? $base . '&' : '') . 'page=' . $p;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div id="page-loader"><div class="loader-ring"></div></div>

<!-- Navbar -->
<nav class="navbar solid" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">Canvas<span>Art</span></a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="gallery.php" class="active">Gallery</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="admin/login.php" class="btn btn-primary btn-sm">Admin</a></li>
    </ul>
    <div class="nav-toggle"><span></span><span></span><span></span></div>
  </div>
</nav>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <span class="section-label">Our Collection</span>
    <h1 class="section-title">The Gallery</h1>
    <p class="section-sub">Browse <?= $total ?> original artwork<?= $total !== 1 ? 's' : '' ?> from our curated collection.</p>
  </div>
</div>

<!-- Search & Filter Bar - Centered -->
<div class="gallery-controls">
  <div class="container">
    <form id="gallery-form" method="GET" action="gallery.php" style="text-align: center;">
      <!-- Hidden inputs -->
      <input type="hidden" name="page"     value="1">
      <input type="hidden" name="category" value="<?= $categoryId ?>">

      <!-- Category filters - Centered -->
      <div class="filter-tabs" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
        <button type="button"
                class="filter-tab <?= $categoryId === 0 ? 'active' : '' ?>"
                data-cat="0"
                onclick="setCategory(0)">
          All
        </button>
        <?php foreach ($categories as $cat): ?>
          <button type="button"
                  class="filter-tab <?= $categoryId === (int)$cat['id'] ? 'active' : '' ?>"
                  data-cat="<?= $cat['id'] ?>"
                  onclick="setCategory(<?= $cat['id'] ?>)">
            <?= e($cat['name']) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Results count - Centered -->
      <div class="gallery-results" style="text-align: center; margin-top: 0.5rem;">
        <span style="color: var(--gray); font-size: 0.85rem;">
          <?= $total ?> result<?= $total !== 1 ? 's' : '' ?>
        </span>
      </div>
    </form>
  </div>
</div>

<!-- Artwork Grid -->
<section class="section-pad">
  <div class="container">
    <div class="artwork-grid">
      <?php if (empty($artworks)): ?>
        <div class="no-results">
          <h3>No artworks found</h3>
          <p>Try a different search term or category.</p>
          <a href="gallery.php" class="btn btn-outline" style="margin-top:1rem">Clear Filters</a>
        </div>
      <?php else: ?>
        <?php foreach ($artworks as $i => $art): ?>
          <a href="artwork.php?id=<?= $art['id'] ?>"
             class="artwork-card fade-in"
             style="transition-delay:<?= ($i % 9) * 0.06 ?>s">
            <div class="artwork-card-img">
              <img src="<?= artworkImg($art['image']) ?>"
                   alt="<?= e($art['title']) ?>"
                   loading="lazy">
              <div class="artwork-card-overlay">
                <span class="btn btn-outline" style="color:#fff;border-color:#fff;padding:.5rem 1.5rem;font-size:.75rem">View Details</span>
              </div>
            </div>
            <div class="artwork-card-body">
              <span class="artwork-category"><?= e($art['category_name']) ?></span>
              <h3 class="artwork-title"><?= e($art['title']) ?></h3>
              <p class="artwork-artist">by <?= e($art['artist_name']) ?></p>
              <?php if ($art['price'] > 0): ?>
                <p class="artwork-price">$<?= number_format($art['price'], 0) ?></p>
              <?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <div class="pagination">
        <!-- Prev -->
        <?php if ($page > 1): ?>
          <a href="<?= paginationUrl($page - 1, $baseQuery) ?>" class="page-btn">&#8249;</a>
        <?php else: ?>
          <span class="page-btn disabled">&#8249;</span>
        <?php endif; ?>

        <!-- Page numbers -->
        <?php
        $range = 2;
        for ($p = 1; $p <= $totalPages; $p++):
          if ($p === 1 || $p === $totalPages || abs($p - $page) <= $range):
        ?>
          <?php if (abs($p - $page) === $range + 1 && $p !== 1 && $p !== $totalPages): ?>
            <span class="page-btn disabled">…</span>
          <?php endif; ?>
          <a href="<?= paginationUrl($p, $baseQuery) ?>"
             class="page-btn <?= $p === $page ? 'active' : '' ?>">
            <?= $p ?>
          </a>
        <?php
          endif;
        endfor;
        ?>

        <!-- Next -->
        <?php if ($page < $totalPages): ?>
          <a href="<?= paginationUrl($page + 1, $baseQuery) ?>" class="page-btn">&#8250;</a>
        <?php else: ?>
          <span class="page-btn disabled">&#8250;</span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
<script>
// Category filter helper
function setCategory(id) {
  document.querySelector('[name="category"]').value = id;
  document.getElementById('gallery-form').submit();
}
</script>
</body>
</html>
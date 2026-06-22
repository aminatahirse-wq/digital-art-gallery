<?php
/**
 * CanvasArt Gallery — Artwork Detail Page
 * artwork.php
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id      = (int)($_GET['id'] ?? 0);
$artwork = $id ? getArtworkById($pdo, $id) : null;

if (!$artwork) {
    // Graceful 404
    header("HTTP/1.0 404 Not Found");
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Artwork Not Found — CanvasArt</title>
      <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--beige)">
      <div class="text-center" style="padding:2rem">
        <h1 class="section-title">Artwork Not Found</h1>
        <p class="section-sub" style="margin-bottom:2rem">The artwork you're looking for doesn't exist or has been removed.</p>
        <a href="gallery.php" class="btn btn-primary">Back to Gallery</a>
      </div>
    </body>
    </html>
    <?php
    exit;
}

$pageTitle = $artwork['title'] . ' by ' . $artwork['artist_name'] . ' — CanvasArt';

// Related artworks (same category, exclude current)
$related = $pdo->prepare(
  "SELECT a.*, c.name AS category_name
   FROM artworks a
   JOIN categories c ON a.category_id = c.id
   WHERE a.category_id = :cat AND a.id != :id AND a.status = 'active'
   LIMIT 3"
);
$related->execute([':cat' => $artwork['category_id'], ':id' => $id]);
$relatedWorks = $related->fetchAll();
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

<!-- Breadcrumb -->
<div style="background:var(--beige); padding:calc(var(--nav-height) + 1.5rem) 0 1.5rem;">
  <div class="container">
    <p style="font-size:.8rem;color:var(--gray)">
      <a href="index.php"   style="color:var(--gold)">Home</a> /
      <a href="gallery.php" style="color:var(--gold)">Gallery</a> /
      <?= e($artwork['title']) ?>
    </p>
  </div>
</div>

<!-- Detail Section -->
<section class="section-pad">
  <div class="container">
    <div class="detail-layout">

      <!-- Left: Image -->
      <div class="detail-img fade-in">
        <img src="<?= artworkImg($artwork['image']) ?>"
             alt="<?= e($artwork['title']) ?>">
      </div>

      <!-- Right: Info -->
      <div class="fade-in" style="transition-delay:.12s">
        <div class="detail-info-top">
          <span class="detail-category"><?= e($artwork['category_name']) ?></span>
          <?php if ($artwork['year_created']): ?>
            <span class="detail-year"><?= e($artwork['year_created']) ?></span>
          <?php endif; ?>
        </div>

        <h1 class="detail-title"><?= e($artwork['title']) ?></h1>
        <p class="detail-artist">by <strong><?= e($artwork['artist_name']) ?></strong></p>

        <div class="detail-divider"></div>

        <?php if ($artwork['description']): ?>
          <p style="color:var(--charcoal);line-height:1.85;font-size:.95rem">
            <?= nl2br(e($artwork['description'])) ?>
          </p>
        <?php endif; ?>

        <!-- Meta grid -->
        <div class="detail-meta">
          <?php if ($artwork['medium']): ?>
            <div class="meta-item">
              <label>Medium</label>
              <span><?= e($artwork['medium']) ?></span>
            </div>
          <?php endif; ?>
          <?php if ($artwork['dimensions']): ?>
            <div class="meta-item">
              <label>Dimensions</label>
              <span><?= e($artwork['dimensions']) ?></span>
            </div>
          <?php endif; ?>
          <?php if ($artwork['year_created']): ?>
            <div class="meta-item">
              <label>Year</label>
              <span><?= e($artwork['year_created']) ?></span>
            </div>
          <?php endif; ?>
          <div class="meta-item">
            <label>Category</label>
            <span><?= e($artwork['category_name']) ?></span>
          </div>
        </div>

        <?php if ($artwork['price'] > 0): ?>
          <p style="font-family:var(--font-display);font-size:2rem;color:var(--gold);margin-bottom:1.5rem">
            $<?= number_format($artwork['price'], 0) ?>
          </p>
        <?php endif; ?>

        <div style="display:flex;gap:1rem;flex-wrap:wrap">
          <a href="contact.php" class="btn btn-primary">Enquire About This Piece</a>
          <a href="gallery.php" class="btn btn-outline">← Back to Gallery</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Artworks -->
<?php if (!empty($relatedWorks)): ?>
<section class="section-pad bg-beige">
  <div class="container">
    <div class="text-center fade-in">
      <span class="section-label">More Like This</span>
      <h2 class="section-title">Related Artworks</h2>
    </div>
    <div class="artwork-grid">
      <?php foreach ($relatedWorks as $rel): ?>
        <a href="artwork.php?id=<?= $rel['id'] ?>" class="artwork-card fade-in">
          <div class="artwork-card-img">
            <img src="<?= artworkImg($rel['image']) ?>" alt="<?= e($rel['title']) ?>" loading="lazy">
            <div class="artwork-card-overlay">
              <span class="btn btn-outline" style="color:#fff;border-color:#fff;padding:.5rem 1.5rem;font-size:.75rem">View Details</span>
            </div>
          </div>
          <div class="artwork-card-body">
            <span class="artwork-category"><?= e($rel['category_name']) ?></span>
            <h3 class="artwork-title"><?= e($rel['title']) ?></h3>
            <p class="artwork-artist">by <?= e($rel['artist_name']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
<?php
/**
 * CanvasArt Gallery — Home Page
 * index.php
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$featured    = getFeaturedArtworks($pdo, 6);
$categories  = getCategories($pdo);
$pageTitle   = 'CanvasArt Gallery — Where Art Meets Vision';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="CanvasArt Gallery — Discover and collect original artworks from emerging and established artists.">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Page Loader -->
<div id="page-loader"><div class="loader-ring"></div></div>

<!-- ── Navbar (transparent over hero) ── -->
<nav class="navbar transparent" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">Canvas<span>Art</span></a>
    <ul class="nav-links">
      <li><a href="index.php"      class="active">Home</a></li>
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="admin/login.php" class="btn btn-primary btn-sm" style="border-radius:4px">Admin</a></li>
    </ul>
    <div class="nav-toggle" id="navToggle">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>

<!-- ── Hero ─────────────────────────────────────────────────── -->
<section class="hero">
  <div class="hero-bg">
    <div class="hero-shape hero-shape-1"></div>
    <div class="hero-shape hero-shape-2"></div>
  </div>
  <div class="hero-inner container">
    <p class="hero-subtitle">Sara Art Collection</p>
    <h1 class="hero-title">
      Where <em>Art</em> Meets<br>
      the Infinite Soul
    </h1>
    <p class="hero-desc">
      Every artwork tells a story—explore and listen.
    </p>
    <div class="hero-btns">
      <a href="gallery.php" class="btn btn-primary">Explore Gallery</a>
      <a href="about.php"   class="btn btn-outline" style="color:#C9A96E;border-color:#C9A96E;">Our Story</a>
    </div>
  </div>
  
</section>

<!-- ── Featured Artworks ─────────────────────────────────────── -->
<section class="featured section-pad" id="featured">
  <div class="container">
    <div class="text-center fade-in">
      <span class="section-label">Curated Selection</span>
      <h2 class="section-title">Featured Artworks</h2>
      <p class="section-sub">Hand-picked masterpieces that define our collection — a blend of tradition, emotion, and innovation.</p>
    </div>

    <div class="artwork-grid">
      <?php if (empty($featured)): ?>
        <div class="no-results" style="grid-column:1/-1">
          <h3>No Featured Artworks Yet</h3>
          <p>Visit the <a href="admin/dashboard.php" style="color:var(--gold)">admin panel</a> to add artworks.</p>
        </div>
      <?php else: ?>
        <?php foreach ($featured as $i => $art): ?>
          <a href="artwork.php?id=<?= $art['id'] ?>" class="artwork-card fade-in" style="transition-delay:<?= $i * 0.08 ?>s">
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

    <div class="text-center" style="margin-top:3rem">
      <a href="gallery.php" class="btn btn-outline">View All Works</a>
    </div>
  </div>
</section>



<!-- ── About Preview ──────────────────────────────────────────── -->
<section class="about-preview section-pad">
  <div class="container">
    <div class="about-preview-inner" style="display: flex; justify-content: center; text-align: center;">
      <div class="about-text fade-in" style="max-width: 800px; margin: 0 auto; text-align: center;">
        <span class="section-label" style="display: inline-block;">Our Story</span>
        <h2 class="section-title light" style="text-align: center;">A Space Where Art Breathes Freely</h2>
        <p style="color: rgba(255,255,255,.7); max-width: 700px; margin: 1.5rem auto; line-height: 1.9; font-size: 1rem;">
          Founded with a passion for authentic artistic expression, CanvasArt Gallery brings together 
          emerging and established artists under one roof. We believe that art is not merely decoration 
          — it is a conversation between creator and viewer.
        </p>
        
        <div class="about-stats" style="display: flex; justify-content: center; gap: 4rem; margin: 2rem 0 2.5rem;">
        
        
        <a href="about.php" class="btn btn-primary" style="margin-top: 0.5rem;">Learn More →</a>
      </div>
    </div>
  </div>
</section>
<!-- Footer -->
<footer class="footer" style="background: #111111; color: #fff;">
  <div class="container">
    <div class="footer-grid" style="display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 3rem; padding: 3rem 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
      
      <!-- Brand Column -->
      <div class="footer-brand">
        <a href="index.php" style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #FFFFFF; text-decoration: none; font-weight: 700;">Canvas<span style="color: #C9A96E;">Art</span></a>
        <p style="color: rgba(255,255,255,0.7); margin-top: 1rem; line-height: 1.8; font-size: 0.875rem;">A premium destination for art lovers, collectors, and creators. We celebrate the beauty of human expression.</p>
      </div>
      
      <!-- Navigation Column -->
      <div class="footer-col">
        <h4 style="color: #FFFFFF; font-size: 0.8rem; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1.2rem; font-weight: 600;">Navigation</h4>
        <ul style="list-style: none; padding: 0;">
          <li><a href="index.php" style="color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; display: block; margin-bottom: 0.6rem;">Home</a></li>
          <li><a href="gallery.php" style="color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; display: block; margin-bottom: 0.6rem;">Gallery</a></li>
          <li><a href="about.php" style="color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; display: block; margin-bottom: 0.6rem;">About</a></li>
          <li><a href="contact.php" style="color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; display: block; margin-bottom: 0.6rem;">Contact</a></li>
        </ul>
      </div>
      
      <!-- Categories Column - NO "All" LINK -->
      <div class="footer-col">
        <h4 style="color: #FFFFFF; font-size: 0.8rem; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1.2rem; font-weight: 600;">Categories</h4>
        <ul style="list-style: none; padding: 0;">
          <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
              <li>
                <a href="gallery.php?category=<?= $cat['id'] ?>" 
                   style="color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; display: block; margin-bottom: 0.6rem; transition: color 0.3s;">
                  <?= e($cat['name']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li style="color: rgba(255,255,255,0.6); font-size: 0.875rem;">No categories available</li>
          <?php endif; ?>
        </ul>
      </div>
      
      <!-- Contact Column -->
      <div class="footer-col">
        <h4 style="color: #FFFFFF; font-size: 0.8rem; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1.2rem; font-weight: 600;">Contact</h4>
        <ul style="list-style: none; padding: 0;">
          <li style="color: rgba(255,255,255,0.6); font-size: 0.875rem; margin-bottom: 0.6rem;">info@canvasart.com</li>
          <li style="color: rgba(255,255,255,0.6); font-size: 0.875rem; margin-bottom: 0.6rem;">03338200670</li>
          <li style="color: rgba(255,255,255,0.6); font-size: 0.875rem; margin-bottom: 0.6rem;">House No 425,Sarhand colony</li>
        </ul>
      </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="footer-bottom" style="display: flex; justify-content: space-between; align-items: center; padding-top: 1.5rem;">
      <p style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">  CanvasArt Gallery</p>
      <p style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">Designed for art lovers</p>
    </div>
  </div>
</footer>

<style>
.footer {
  background: #111111;
}
.footer-col a:hover {
  color: #C9A96E !important;
}
</style>
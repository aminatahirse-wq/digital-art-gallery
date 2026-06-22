<?php
/**
 * CanvasArt Gallery — About Page
 * about.php
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';
$pageTitle = 'About — CanvasArt Gallery';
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
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="about.php" class="active">About</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="admin/login.php" class="btn btn-primary btn-sm">Admin</a></li>
    </ul>
    <div class="nav-toggle"><span></span><span></span><span></span></div>
  </div>
</nav>

<!-- About Hero -->
<section class="about-hero-section">
  <div class="container">
    <span class="section-label">Who We Are</span>
    <h1 class="section-title light">Celebrating Art<br>in Every Form</h1>
    <p>CanvasArt Gallery is a premier destination for discovering, collecting, and experiencing original works of art from talented creators around the globe.</p>
  </div>
</section>

<!-- Artist Profile -->
<section class="section-pad">
  <div class="container">
    <div class="artist-profile-grid">
      <div class="artist-photo fade-in">
       <img src="uploads/art.JPG"  
             alt="Gallery Founder" 
             style="width: 100%; height: auto; border-radius: 8px; object-fit: cover;">
      </div>
      <div class="artist-info fade-in" style="transition-delay:.12s">
        <span class="section-label">Founder &amp; Curator</span>
        <h2>Sara Tahir</h2>
        <p class="artist-title-role">Gallery Director &amp; Lead Curator</p>
        <div class="artist-bio">
          <p>Hi, I'm Sara, and I began my art journey with a love for colors, creativity, and self-expression.</p>
          <p>Every artwork I create reflects my imagination, emotions, and the beauty I see around me.</p>
          <p>This Digital Art Gallery showcases my creations and allows me to share my artistic passion with the world.</p>
        </div>
        <div style="display:flex;gap:1rem;margin-top:2rem;flex-wrap:wrap">
          <a href="gallery.php" class="btn btn-primary">View Our Collection</a>
          <a href="contact.php" class="btn btn-outline">Get in Touch</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="section-pad bg-beige">
  <div class="container">
    <div class="text-center fade-in" style="margin-bottom:3rem">
      <span class="section-label">Our Purpose</span>
      <h2 class="section-title">Mission &amp; Vision</h2>
    </div>
    <div class="mission-vision">
      <div class="mv-card mission fade-in">
        <h3>Our Mission</h3>
        <p>To champion authentic artistic expression by providing artists a prestigious platform to share their work, and by connecting collectors and art enthusiasts with pieces that resonate on a deeply personal level.</p>
        <p style="margin-top:1rem">We are committed to fair representation, transparent pricing, and building lasting relationships between artists and the communities that support them.</p>
      </div>
      <div class="mv-card vision fade-in" style="transition-delay:.1s">
        <h3>Our Vision</h3>
        <p>A world where art is accessible to all — where a single painting can change a room, a sculpture can stop you mid-step, and a photograph can reframe how you see the world around you.</p>
        <p style="margin-top:1rem">We envision CanvasArt as the most trusted name in art for the next generation of collectors, dreamers, and creators.</p>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section-pad">
  <div class="container">
    <div class="text-center fade-in" style="margin-bottom:3rem">
      <span class="section-label">What We Stand For</span>
      <h2 class="section-title">Our Core Values</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.5rem">
      <?php
      $values = [
        ['Authenticity', 'Every artwork in our collection is an original — never a reproduction.'],
        ['Community', 'We invest in artists long-term, fostering careers not just transactions.'],
        ['Accessibility', 'Art should be for everyone, not just the elite.'],
        ['Excellence', 'We maintain the highest curatorial standards in every selection.'],
      ];
      foreach ($values as $v): ?>
        <div class="category-card fade-in" style="text-align:left;padding:2rem">
          <h4 style="font-size:1rem;font-weight:600;margin-bottom:.4rem;color:var(--black)"><?= $v[0] ?></h4>
          <p style="font-size:.875rem;color:var(--gray);line-height:1.7"><?= $v[1] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
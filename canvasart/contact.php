<?php
/**
 * CanvasArt Gallery — Contact Page
 * contact.php
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';
session_start();

$success = '';
$errors  = [];
$formData = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

// ── Handle Form Submission ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $formData['name']    = trim($_POST['name']    ?? '');
    $formData['email']   = trim($_POST['email']   ?? '');
    $formData['subject'] = trim($_POST['subject'] ?? '');
    $formData['message'] = trim($_POST['message'] ?? '');

    // Validation
    if (empty($formData['name']))
        $errors[] = 'Your name is required.';
    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email address.';
    if (empty($formData['message']))
        $errors[] = 'Message cannot be empty.';
    if (strlen($formData['message']) < 10)
        $errors[] = 'Message should be at least 10 characters.';

    // Save to DB if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO contact_messages (name, email, subject, message)
                 VALUES (:name, :email, :subject, :message)"
            );
            $stmt->execute([
                ':name'    => $formData['name'],
                ':email'   => $formData['email'],
                ':subject' => $formData['subject'],
                ':message' => $formData['message'],
            ]);
            $success  = 'Thank you, ' . e($formData['name']) . '! Your message has been sent. We\'ll be in touch shortly.';
            $formData = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
        } catch (PDOException $e) {
            $errors[] = 'Sorry, we could not send your message right now. Please try again later.';
        }
    }
}

$pageTitle = 'Contact — CanvasArt Gallery';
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
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php" class="active">Contact</a></li>
      <li><a href="admin/login.php" class="btn btn-primary btn-sm">Admin</a></li>
    </ul>
    <div class="nav-toggle"><span></span><span></span><span></span></div>
  </div>
</nav>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <span class="section-label">Reach Out</span>
    <h1 class="section-title">Get in Touch</h1>
    <p class=section-sub">Every painting tells a story, and I'd be delighted to share mine with you.</p>
  </div>
</div>

<!-- Contact Section -->
<section class="section-pad">
  <div class="container">
    <div class="contact-layout">

      <!-- Contact Info -->
      <div class="fade-in">
        <div class="contact-info">
          <h2>Let's Start a Conversation</h2>
          <p>Whether you're interested in purchasing my artwork, or simply learning more about my artistic journey, I'd be delighted to hear from you and answer any questions you may have.</p>
        </div>

        <div class="contact-item">
          <div class="contact-icon">📍</div>
          <div class="contact-text">
            <label>Address</label>
            <span>House No 425,Sarhand Colony</span>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">📧</div>
          <div class="contact-text">
            <label>Email</label>
            <span>info@canvasart.com</span>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">📞</div>
          <div class="contact-text">
            <label>Phone</label>
            <span>03338200670</span>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">🕒</div>
          <div class="contact-text">
            <label>Live Gallery Hours</label>
            <span>Sun: 12pm – 5pm</span>
          </div>
        </div>

        <!-- Simple decorative quote -->
        <blockquote style="margin-top:2.5rem;border-left:3px solid var(--gold);padding-left:1.2rem;font-family:var(--font-display);font-style:italic;color:var(--charcoal);font-size:1.1rem;line-height:1.6">
          "Art enables us to find ourselves and lose ourselves at the same time."
          <footer style="font-family:var(--font-body);font-size:.75rem;font-style:normal;color:var(--gray);margin-top:.4rem">— Thomas Merton</footer>
        </blockquote>
      </div>

      <!-- Contact Form -->
      <div class="form-card fade-in" style="transition-delay:.1s">
        <h3>Send Us a Message</h3>

        <?php if ($success): ?>
          <div class="alert alert-success flash-alert"><?= $success ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-error">
            <?php foreach ($errors as $err): ?>
              <div>• <?= e($err) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="contact.php" id="contact-form">
          <div class="form-row">
            <div class="form-group">
              <label for="contact-name">Your Name *</label>
              <input type="text"
                     id="contact-name"
                     name="name"
                     value="<?= e($formData['name']) ?>"
                     placeholder="Amina Tahir"
                     required>
            </div>
            <div class="form-group">
              <label for="contact-email">Email Address *</label>
              <input type="email"
                     id="contact-email"
                     name="email"
                     value="<?= e($formData['email']) ?>"
                     placeholder="Amina@gmail.com"
                     required>
            </div>
          </div>
          <div class="form-group">
            <label for="contact-subject">Subject</label>
            <input type="text"
                   id="contact-subject"
                   name="subject"
                   value="<?= e($formData['subject']) ?>"
                   placeholder="Artwork enquiry, Commission, General…">
          </div>
          <div class="form-group">
            <label for="contact-message">Message *</label>
            <textarea id="contact-message"
                      name="message"
                      placeholder="Tell us about your interest, the artwork you have in mind, or anything else…"
                      required><?= e($formData['message']) ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
            Send Message →
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
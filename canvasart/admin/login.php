<?php
/**
 * CanvasArt Gallery — Admin Login
 * admin/login.php
 */
session_start();
require_once '../includes/db.php';

// Already logged in? Go to dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        // Fetch user by username
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $admin = $stmt->fetch();

        // Verify password (bcrypt)
        // NOTE: Default seed password hash is "password". Change via admin panel after setup.
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — CanvasArt</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    body { margin: 0; }
  </style>
</head>
<body class="login-body">
  <div class="login-card">
    <div class="login-logo">Canvas<span>Art</span></div>
    <p style="font-size:.8rem;color:#6B7280;margin-bottom:1.5rem">Admin Panel · Sign In</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text"
               id="username"
               name="username"
               placeholder="admin"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               required
               autofocus>
      </div>
      <div class="form-group" style="margin-bottom:1.5rem">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.75rem">
        Sign In →
      </button>
    </form>

    <p style="font-size:.75rem;color:#9CA3AF;margin-top:1.5rem;text-align:center">
      Default: admin / password
      <br><a href="../index.php" style="color:var(--primary)">← Back to Gallery</a>
    </p>
  </div>
</body>
</html>
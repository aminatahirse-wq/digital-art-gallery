<?php
/**
 * CanvasArt Gallery — Admin Auth Guard
 * admin/includes/auth.php
 *
 * Include this at the top of every admin page (except login).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If not logged in, redirect to login page
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) . 'admin/login.php');
    exit;
}

// Provide shortcut variable for views
$adminUser = $_SESSION['admin_username'] ?? 'Admin';
?>
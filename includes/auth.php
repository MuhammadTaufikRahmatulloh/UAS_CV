<?php
// includes/auth.php
// Helper untuk session login (user biasa maupun admin)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_username() {
    return $_SESSION['username'] ?? null;
}

// Wajib login sebagai user biasa (role user), redirect ke login.php jika belum
function require_user_login($login_url = 'login.php') {
    if (!is_logged_in()) {
        header("Location: $login_url");
        exit;
    }
}

// Wajib login sebagai admin, redirect ke Admin/index.php jika belum
function require_admin_login($login_url = 'index.php') {
    if (!is_logged_in() || !is_admin()) {
        header("Location: $login_url");
        exit;
    }
}

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

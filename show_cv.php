<?php
// show_cv.php
// Menampilkan CV berdasarkan username, diakses lewat rewrite: /project_cv/{username}
require_once 'includes/db.php';
require_once 'includes/auth.php';

$ASSET_PREFIX = '';

$username = $_GET['username'] ?? '';
$username = trim($username, '/');

if ($username === '') {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, username, full_name FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$viewed_user = $stmt->get_result()->fetch_assoc();

if (!$viewed_user) {
    http_response_code(404);
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>404</title>
    <link rel='stylesheet' href='assets/css/style.css'></head><body>
    <div style='text-align:center; margin-top:100px; font-family:Poppins,sans-serif;'>
        <h1 style='font-size:3em; color:#764ba2;'>404</h1>
        <p>User dengan username <b>" . h($username) . "</b> tidak ditemukan.</p>
        <a href='index.php' style='color:#667eea;'>&larr; Kembali ke CV Default</a>
    </div></body></html>";
    exit;
}

// Cek apakah CV yang dilihat ini adalah CV default
$setting = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'default_username' LIMIT 1")->fetch_assoc();
$is_default = ($setting && $setting['setting_value'] === $viewed_user['username']);
$is_owner = is_logged_in() && current_user_id() == $viewed_user['id'];

require 'templates/cv_template.php';

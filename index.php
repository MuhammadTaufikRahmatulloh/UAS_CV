<?php
// index.php
// Menampilkan CV default (ditentukan oleh Admin lewat tabel settings)
require_once 'includes/db.php';
require_once 'includes/auth.php';

$ASSET_PREFIX = '';

// Ambil username default dari tabel settings
$setting = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'default_username' LIMIT 1")->fetch_assoc();
$default_username = $setting['setting_value'] ?? null;

if (!$default_username) {
    echo "<h2 style='font-family:sans-serif; text-align:center; margin-top:50px;'>Belum ada CV default yang diatur oleh Admin.</h2>";
    exit;
}

$stmt = $conn->prepare("SELECT id, username, full_name FROM users WHERE username = ?");
$stmt->bind_param("s", $default_username);
$stmt->execute();
$viewed_user = $stmt->get_result()->fetch_assoc();

if (!$viewed_user) {
    echo "<h2 style='font-family:sans-serif; text-align:center; margin-top:50px;'>User default tidak ditemukan.</h2>";
    exit;
}

$is_default = true;
$is_owner = is_logged_in() && current_user_id() == $viewed_user['id'];

require 'templates/cv_template.php';

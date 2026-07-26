<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin_login('../index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = strtolower(trim($_POST['username'] ?? ''));
    $password  = $_POST['password'] ?? '';

    $reserved = ['admin', 'login.php', 'register.php', 'logout.php', 'dashboard.php', 'assets', 'includes', 'actions', 'templates'];

    if (!preg_match('/^[a-z0-9_]+$/', $username) || in_array($username, $reserved)) {
        header("Location: ../dashboard.php?error=" . urlencode("Username tidak valid atau merupakan kata yang dipakai sistem."));
        exit;
    }

    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    if ($check->get_result()->fetch_assoc()) {
        header("Location: ../dashboard.php?error=" . urlencode("Username sudah dipakai."));
        exit;
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $username, $hash, $full_name);
    $stmt->execute();
    $new_id = $stmt->insert_id;

    $stmt2 = $conn->prepare("INSERT INTO profile (user_id, headline, email, phone, location, summary) VALUES (?, 'Belum diisi', '-', '-', '-', 'Silakan lengkapi ringkasan profesional.')");
    $stmt2->bind_param("i", $new_id);
    $stmt2->execute();
}

header("Location: ../dashboard.php?msg=user_added");
exit;

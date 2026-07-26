<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin_login('../index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    // Pastikan username valid & merupakan role user
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? AND role = 'user'");
    $check->bind_param("s", $username);
    $check->execute();

    if ($check->get_result()->fetch_assoc()) {
        $stmt = $conn->prepare("
            INSERT INTO settings (setting_key, setting_value) VALUES ('default_username', ?)
            ON DUPLICATE KEY UPDATE setting_value = ?
        ");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
    }
}

header("Location: ../dashboard.php?msg=default_set");
exit;

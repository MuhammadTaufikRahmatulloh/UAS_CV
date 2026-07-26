<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin_login('../index.php');

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    // Jangan izinkan hapus akun admin
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Jika user yang dihapus adalah default CV, hapus juga settingnya
    $conn->query("DELETE FROM settings WHERE setting_key='default_username' AND setting_value NOT IN (SELECT username FROM users)");
}

header("Location: ../dashboard.php?msg=user_deleted");
exit;

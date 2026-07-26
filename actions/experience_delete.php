<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_user_login('../login.php');

$uid = current_user_id();
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM experience WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $uid);
    $stmt->execute();
    $stmt->close();
}

header("Location: ../dashboard.php?deleted=1");
exit;

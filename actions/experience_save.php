<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_user_login('../login.php');

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $position    = trim($_POST['position']);
    $company     = trim($_POST['company']);
    $period      = trim($_POST['period']);
    $description = trim($_POST['description']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE experience SET position=?, company=?, period=?, description=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssii", $position, $company, $period, $description, $id, $uid);
    } else {
        $stmt = $conn->prepare("INSERT INTO experience (user_id, position, company, period, description, sort_order) VALUES (?, ?, ?, ?, ?, 999)");
        $stmt->bind_param("issss", $uid, $position, $company, $period, $description);
    }
    $stmt->execute();
    $stmt->close();
}

header("Location: ../dashboard.php?saved=1");
exit;

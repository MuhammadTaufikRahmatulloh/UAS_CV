<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_user_login('../login.php');

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $title       = trim($_POST['title']);
    $subtitle    = trim($_POST['subtitle']);
    $period      = trim($_POST['period']);
    $description = trim($_POST['description']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE projects SET title=?, subtitle=?, period=?, description=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssii", $title, $subtitle, $period, $description, $id, $uid);
    } else {
        $stmt = $conn->prepare("INSERT INTO projects (user_id, title, subtitle, period, description, sort_order) VALUES (?, ?, ?, ?, ?, 999)");
        $stmt->bind_param("issss", $uid, $title, $subtitle, $period, $description);
    }
    $stmt->execute();
    $stmt->close();
}

header("Location: ../dashboard.php?saved=1");
exit;

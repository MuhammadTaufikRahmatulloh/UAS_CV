<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_user_login('../login.php');

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $category = trim($_POST['category']);
    $tags     = trim($_POST['tags']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE skills SET category=?, tags=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssii", $category, $tags, $id, $uid);
    } else {
        $stmt = $conn->prepare("INSERT INTO skills (user_id, category, tags, sort_order) VALUES (?, ?, ?, 999)");
        $stmt->bind_param("iss", $uid, $category, $tags);
    }
    $stmt->execute();
    $stmt->close();
}

header("Location: ../dashboard.php?saved=1");
exit;

<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_user_login('../login.php');

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $institution = trim($_POST['institution']);
    $subtitle    = trim($_POST['subtitle']);
    $period      = trim($_POST['period']);
    $description = trim($_POST['description']);

    if ($id > 0) {
        // Pastikan baris ini benar milik user yang login
        $stmt = $conn->prepare("UPDATE education SET institution=?, subtitle=?, period=?, description=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssii", $institution, $subtitle, $period, $description, $id, $uid);
    } else {
        $stmt = $conn->prepare("INSERT INTO education (user_id, institution, subtitle, period, description, sort_order) VALUES (?, ?, ?, ?, ?, 999)");
        $stmt->bind_param("issss", $uid, $institution, $subtitle, $period, $description);
    }
    $stmt->execute();
    $stmt->close();
}

header("Location: ../dashboard.php?saved=1");
exit;

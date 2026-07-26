<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_user_login('../login.php');

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $headline = trim($_POST['headline']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $summary  = trim($_POST['summary']);

    // Cek apakah profil sudah ada
    $check = $conn->prepare("SELECT id FROM profile WHERE user_id = ?");
    $check->bind_param("i", $uid);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {
        $stmt = $conn->prepare("UPDATE profile SET headline=?, email=?, phone=?, location=?, summary=? WHERE user_id=?");
        $stmt->bind_param("sssssi", $headline, $email, $phone, $location, $summary, $uid);
    } else {
        $stmt = $conn->prepare("INSERT INTO profile (user_id, headline, email, phone, location, summary) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $uid, $headline, $email, $phone, $location, $summary);
    }
    $stmt->execute();
    $stmt->close();
}

header("Location: ../dashboard.php?saved=1");
exit;

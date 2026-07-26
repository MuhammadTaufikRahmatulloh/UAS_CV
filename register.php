<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = strtolower(trim($_POST['username'] ?? ''));
    $full_name = trim($_POST['full_name'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (!preg_match('/^[a-z0-9_]+$/', $username)) {
        $error = "Username hanya boleh huruf kecil, angka, dan underscore (contoh: budi_santoso).";
    } elseif (in_array($username, ['admin', 'login.php', 'register.php', 'logout.php', 'dashboard.php', 'assets', 'includes', 'actions', 'templates'])) {
        $error = "Username tidak boleh menggunakan kata tersebut (dipakai sistem).";
    } elseif (strlen($password) < 4) {
        $error = "Password minimal 4 karakter.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            $error = "Username sudah dipakai, silakan pilih yang lain.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $username, $hash, $full_name);
            $stmt->execute();
            $new_id = $stmt->insert_id;

            // Buat baris profile kosong awal supaya user langsung bisa isi lewat dashboard
            $stmt2 = $conn->prepare("INSERT INTO profile (user_id, headline, email, phone, location, summary) VALUES (?, 'Belum diisi', '-', '-', '-', 'Silakan lengkapi ringkasan profesional kamu di halaman edit.')");
            $stmt2->bind_param("i", $new_id);
            $stmt2->execute();

            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Aplikasi CV</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-box">
            <h2><i class="fas fa-user-plus"></i> Daftar Akun</h2>
            <p class="sub">Buat akun untuk mendapatkan CV publik sendiri</p>

            <?php if ($success): ?>
                <div class="alert-success" style="margin-bottom:16px;">
                    Akun berhasil dibuat! Silakan <a href="login.php">login di sini</a>.
                </div>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert-error"><?= h($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" required autofocus value="<?= h($_POST['full_name'] ?? '') ?>">

                    <label>Username (untuk URL CV kamu)</label>
                    <input type="text" name="username" placeholder="contoh: budi_santoso" required value="<?= h($_POST['username'] ?? '') ?>">

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Daftar</button>
                </form>
            <?php endif; ?>

            <div class="auth-links">
                Sudah punya akun? <a href="login.php">Login di sini</a><br>
                <a href="index.php">&larr; Kembali ke CV</a>
            </div>
        </div>
    </div>
</body>
</html>

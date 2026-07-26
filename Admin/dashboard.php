<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_admin_login('index.php');

$users = $conn->query("SELECT * FROM users ORDER BY role DESC, created_at ASC");
$setting = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'default_username' LIMIT 1")->fetch_assoc();
$default_username = $setting['setting_value'] ?? null;

$total_users = $conn->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Aplikasi CV</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f4f6f9; min-height:100vh;">

    <div class="admin-wrap">
        <div class="admin-header">
            <div>
                <h1><i class="fas fa-user-shield"></i> Admin Panel</h1>
                <p>Login sebagai <b><?= h(current_username()) ?></b> &middot; Total user: <?= (int)$total_users ?></p>
            </div>
            <div class="nav-actions">
                <a href="../index.php" class="btn btn-light"><i class="fas fa-eye"></i> Lihat CV Default</a>
                <a href="logout.php" class="btn btn-light"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i>
            <?php
                $messages = [
                    'default_set' => 'CV default berhasil diubah.',
                    'user_added' => 'User baru berhasil ditambahkan.',
                    'user_deleted' => 'User berhasil dihapus.',
                ];
                echo h($messages[$_GET['msg']] ?? 'Berhasil.');
            ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert-error"><?= h($_GET['error']) ?></div>
        <?php endif; ?>

        <div class="admin-card">
            <h2 style="margin-bottom:15px; color:var(--primary);"><i class="fas fa-users"></i> Daftar Pengguna</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>URL CV Publik</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($u = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($u['full_name']) ?></td>
                        <td><?= h($u['username']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= h($u['role']) ?></span>
                            <?php if ($u['username'] === $default_username): ?>
                                <span class="badge badge-default"><i class="fas fa-star"></i> Default</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['role'] === 'user'): ?>
                                <a href="../<?= h($u['username']) ?>" target="_blank">/project_cv/<?= h($u['username']) ?></a>
                            <?php else: ?>
                                <span style="color:#aaa;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['role'] === 'user'): ?>
                                <?php if ($u['username'] !== $default_username): ?>
                                <form class="inline-form" action="actions/set_default.php" method="POST">
                                    <input type="hidden" name="username" value="<?= h($u['username']) ?>">
                                    <button type="submit" class="btn btn-light" style="padding:6px 12px; font-size:0.8em;"><i class="fas fa-star"></i> Jadikan Default</button>
                                </form>
                                <?php endif; ?>
                                <a href="actions/delete_user.php?id=<?= (int)$u['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus user <?= h($u['username']) ?> beserta seluruh data CV-nya?')"><i class="fas fa-trash"></i></a>
                            <?php else: ?>
                                <span style="color:#aaa;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="admin-card">
            <h2 style="margin-bottom:5px; color:var(--primary);"><i class="fas fa-user-plus"></i> Tambah User Baru</h2>
            <p style="color:#888; font-size:0.9em; margin-bottom:10px;">Admin juga bisa langsung membuatkan akun untuk user.</p>
            <form action="actions/create_user.php" method="POST" class="add-user-form">
                <input type="text" name="full_name" placeholder="Nama Lengkap" required>
                <input type="text" name="username" placeholder="Username (untuk URL)" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
            </form>
        </div>
    </div>

</body>
</html>

<?php
// templates/cv_template.php
// Dipakai oleh index.php (CV default) dan show_cv.php (CV per-username)
// Variabel yang harus sudah tersedia sebelum include file ini:
//   $conn        -> koneksi mysqli
//   $viewed_user -> array data user (id, username, full_name) yang CV-nya ditampilkan
//   $is_default  -> bool, apakah ini CV default yang ditentukan Admin
//   $is_owner    -> bool, apakah yang sedang login adalah pemilik CV ini

$uid = $viewed_user['id'];

$profileStmt = $conn->prepare("SELECT * FROM profile WHERE user_id = ?");
$profileStmt->bind_param("i", $uid);
$profileStmt->execute();
$profile = $profileStmt->get_result()->fetch_assoc();

$education = $conn->query("SELECT * FROM education WHERE user_id = $uid ORDER BY sort_order ASC");
$experience = $conn->query("SELECT * FROM experience WHERE user_id = $uid ORDER BY sort_order ASC");
$skills = $conn->query("SELECT * FROM skills WHERE user_id = $uid ORDER BY sort_order ASC");
$projects = $conn->query("SELECT * FROM projects WHERE user_id = $uid ORDER BY sort_order ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= h($viewed_user['full_name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $ASSET_PREFIX ?? '' ?>assets/css/style.css">
</head>
<body>

    <div class="navbar">
        <div class="nav-user">
            <?php if (is_logged_in()): ?>
                <i class="fas fa-user-circle"></i> Login sebagai <b><?= h(current_username()) ?></b>
            <?php else: ?>
                <i class="fas fa-globe"></i> Halaman CV Publik
            <?php endif; ?>
        </div>
        <div class="nav-actions">
            <?php if ($is_owner): ?>
                <a href="<?= $ASSET_PREFIX ?? '' ?>dashboard.php" class="btn btn-primary"><i class="fas fa-pen"></i> Edit CV Saya</a>
            <?php endif; ?>
            <?php if (is_logged_in() && is_admin()): ?>
                <a href="<?= $ASSET_PREFIX ?? '' ?>Admin/dashboard.php" class="btn btn-light"><i class="fas fa-cog"></i> Admin Panel</a>
            <?php endif; ?>
            <?php if (!is_logged_in()): ?>
                <a href="<?= $ASSET_PREFIX ?? '' ?>login.php" class="btn btn-light"><i class="fas fa-sign-in-alt"></i> Login</a>
            <?php else: ?>
                <a href="<?= $ASSET_PREFIX ?? '' ?>logout.php" class="btn btn-light"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($is_default): ?>
        <div class="public-banner"><i class="fas fa-star"></i> Ini adalah CV default yang ditampilkan di halaman utama (ditentukan oleh Admin).</div>
    <?php endif; ?>

    <?php if (!$profile): ?>
        <div class="container">
            <div class="content">
                <p style="text-align:center; padding: 60px 0; color:#888;">
                    Pengguna ini belum melengkapi data CV-nya.
                </p>
            </div>
        </div>
    <?php else: ?>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <div class="profile-img"><i class="fas fa-user"></i></div>
                <h1><?= h($viewed_user['full_name']) ?></h1>
                <p class="title"><?= h($profile['headline']) ?></p>
                <div class="contact-info">
                    <span><i class="fas fa-envelope"></i> <?= h($profile['email']) ?></span>
                    <span><i class="fas fa-phone"></i> <?= h($profile['phone']) ?></span>
                    <span><i class="fas fa-map-marker-alt"></i> <?= h($profile['location']) ?></span>
                </div>
            </div>
        </div>

        <div class="content">
            <section class="section">
                <h2 class="section-title"><i class="fas fa-user-tie"></i> Ringkasan Profesional</h2>
                <p class="item-description"><?= nl2br(h($profile['summary'])) ?></p>
            </section>

            <section class="section">
                <h2 class="section-title"><i class="fas fa-graduation-cap"></i> Pendidikan</h2>
                <?php while ($row = $education->fetch_assoc()): ?>
                    <div class="item">
                        <div class="item-header">
                            <div>
                                <div class="item-title"><?= h($row['institution']) ?></div>
                                <div class="item-subtitle"><?= h($row['subtitle']) ?></div>
                            </div>
                            <span class="item-meta"><?= h($row['period']) ?></span>
                        </div>
                        <div class="item-description"><?= nl2br(h($row['description'])) ?></div>
                    </div>
                <?php endwhile; ?>
            </section>

            <section class="section">
                <h2 class="section-title"><i class="fas fa-briefcase"></i> Pengalaman Kerja</h2>
                <?php while ($row = $experience->fetch_assoc()): ?>
                    <div class="item">
                        <div class="item-header">
                            <div>
                                <div class="item-title"><?= h($row['position']) ?></div>
                                <div class="item-subtitle"><?= h($row['company']) ?></div>
                            </div>
                            <span class="item-meta"><?= h($row['period']) ?></span>
                        </div>
                        <div class="item-description"><?= nl2br(h($row['description'])) ?></div>
                    </div>
                <?php endwhile; ?>
            </section>

            <section class="section">
                <h2 class="section-title"><i class="fas fa-code"></i> Keahlian Teknis</h2>
                <div class="skills-container">
                    <?php while ($row = $skills->fetch_assoc()): ?>
                        <div class="skill-item">
                            <div class="skill-category"><?= h($row['category']) ?></div>
                            <div class="skill-tags">
                                <?php foreach (explode(',', $row['tags']) as $tag): ?>
                                    <span class="skill-tag"><?= h(trim($tag)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <section class="section">
                <h2 class="section-title"><i class="fas fa-project-diagram"></i> Proyek Unggulan</h2>
                <?php while ($row = $projects->fetch_assoc()): ?>
                    <div class="item">
                        <div class="item-header">
                            <div>
                                <div class="item-title"><?= h($row['title']) ?></div>
                                <div class="item-subtitle"><?= h($row['subtitle']) ?></div>
                            </div>
                            <span class="item-meta"><?= h($row['period']) ?></span>
                        </div>
                        <div class="item-description"><?= nl2br(h($row['description'])) ?></div>
                    </div>
                <?php endwhile; ?>
            </section>
        </div>

        <div class="footer">
            <div class="social-links">
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p>&copy; 2026 <?= h($viewed_user['full_name']) ?>. URL: /project_cv/<?= h($viewed_user['username']) ?></p>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>

<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_user_login('login.php');

$uid = current_user_id();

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
    <title>Dashboard - Edit CV Saya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="navbar">
        <div class="nav-user"><i class="fas fa-user-circle"></i> Login sebagai <b><?= h(current_username()) ?></b></div>
        <div class="nav-actions">
            <a href="<?= h(current_username()) ?>" class="btn btn-light"><i class="fas fa-eye"></i> Lihat CV Publik Saya</a>
            <a href="logout.php" class="btn btn-light"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert-success"><i class="fas fa-check-circle"></i> Perubahan berhasil disimpan.</div>
    <?php endif; ?>

    <div class="container">
        <div class="header">
            <div class="header-content">
                <h1 style="font-size:2em;"><i class="fas fa-pen"></i> Dashboard - Edit CV Saya</h1>
                <p class="title">URL CV publik kamu: /project_cv/<?= h(current_username()) ?></p>
            </div>
        </div>

        <div class="content">

            <!-- PROFIL -->
            <section class="section">
                <h2 class="section-title"><i class="fas fa-user-tie"></i> Profil & Ringkasan</h2>
                <form action="actions/profile_save.php" method="POST" class="edit-form-box">
                    <label>Headline / Jabatan</label>
                    <input type="text" name="headline" value="<?= h($profile['headline'] ?? '') ?>" required>

                    <div class="form-row">
                        <div>
                            <label>Email</label>
                            <input type="text" name="email" value="<?= h($profile['email'] ?? '') ?>" required>
                        </div>
                        <div>
                            <label>Telepon</label>
                            <input type="text" name="phone" value="<?= h($profile['phone'] ?? '') ?>" required>
                        </div>
                    </div>

                    <label>Lokasi</label>
                    <input type="text" name="location" value="<?= h($profile['location'] ?? '') ?>" required>

                    <label>Ringkasan Profesional</label>
                    <textarea name="summary" rows="4" required><?= h($profile['summary'] ?? '') ?></textarea>

                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i>&nbsp; Simpan Profil</button>
                </form>
            </section>

            <!-- PENDIDIKAN -->
            <section class="section">
                <h2 class="section-title"><i class="fas fa-graduation-cap"></i> Pendidikan</h2>
                <?php while ($row = $education->fetch_assoc()): ?>
                <div class="item-edit-card">
                    <form action="actions/education_save.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <label>Institusi</label>
                        <input type="text" name="institution" value="<?= h($row['institution']) ?>" required>
                        <label>Sub-judul</label>
                        <input type="text" name="subtitle" value="<?= h($row['subtitle']) ?>" required>
                        <label>Periode</label>
                        <input type="text" name="period" value="<?= h($row['period']) ?>" required>
                        <label>Deskripsi</label>
                        <textarea name="description" rows="3"><?= h($row['description']) ?></textarea>
                        <div class="item-edit-actions">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                            <a href="actions/education_delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
                <div class="item-edit-card">
                    <form action="actions/education_save.php" method="POST">
                        <input type="hidden" name="id" value="0">
                        <label>+ Tambah Pendidikan Baru</label>
                        <input type="text" name="institution" placeholder="Institusi" required>
                        <input type="text" name="subtitle" placeholder="Sub-judul" required>
                        <input type="text" name="period" placeholder="Periode" required>
                        <textarea name="description" rows="2" placeholder="Deskripsi"></textarea>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                    </form>
                </div>
            </section>

            <!-- PENGALAMAN -->
            <section class="section">
                <h2 class="section-title"><i class="fas fa-briefcase"></i> Pengalaman Kerja</h2>
                <?php while ($row = $experience->fetch_assoc()): ?>
                <div class="item-edit-card">
                    <form action="actions/experience_save.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <label>Posisi</label>
                        <input type="text" name="position" value="<?= h($row['position']) ?>" required>
                        <label>Perusahaan</label>
                        <input type="text" name="company" value="<?= h($row['company']) ?>" required>
                        <label>Periode</label>
                        <input type="text" name="period" value="<?= h($row['period']) ?>" required>
                        <label>Deskripsi</label>
                        <textarea name="description" rows="3"><?= h($row['description']) ?></textarea>
                        <div class="item-edit-actions">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                            <a href="actions/experience_delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus pengalaman ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
                <div class="item-edit-card">
                    <form action="actions/experience_save.php" method="POST">
                        <input type="hidden" name="id" value="0">
                        <label>+ Tambah Pengalaman Baru</label>
                        <input type="text" name="position" placeholder="Posisi" required>
                        <input type="text" name="company" placeholder="Perusahaan" required>
                        <input type="text" name="period" placeholder="Periode" required>
                        <textarea name="description" rows="2" placeholder="Deskripsi"></textarea>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                    </form>
                </div>
            </section>

            <!-- SKILLS -->
            <section class="section">
                <h2 class="section-title"><i class="fas fa-code"></i> Keahlian Teknis</h2>
                <?php while ($row = $skills->fetch_assoc()): ?>
                <div class="item-edit-card">
                    <form action="actions/skills_save.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <label>Kategori</label>
                        <input type="text" name="category" value="<?= h($row['category']) ?>" required>
                        <label>Tags (pisahkan dengan koma)</label>
                        <input type="text" name="tags" value="<?= h($row['tags']) ?>" required>
                        <div class="item-edit-actions">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                            <a href="actions/skills_delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus kategori ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
                <div class="item-edit-card">
                    <form action="actions/skills_save.php" method="POST">
                        <input type="hidden" name="id" value="0">
                        <label>+ Tambah Kategori Skill Baru</label>
                        <input type="text" name="category" placeholder="Kategori" required>
                        <input type="text" name="tags" placeholder="Tags dipisah koma" required>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                    </form>
                </div>
            </section>

            <!-- PROYEK -->
            <section class="section">
                <h2 class="section-title"><i class="fas fa-project-diagram"></i> Proyek Unggulan</h2>
                <?php while ($row = $projects->fetch_assoc()): ?>
                <div class="item-edit-card">
                    <form action="actions/projects_save.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <label>Judul Proyek</label>
                        <input type="text" name="title" value="<?= h($row['title']) ?>" required>
                        <label>Sub-judul (Tech Stack)</label>
                        <input type="text" name="subtitle" value="<?= h($row['subtitle']) ?>" required>
                        <label>Periode</label>
                        <input type="text" name="period" value="<?= h($row['period']) ?>" required>
                        <label>Deskripsi</label>
                        <textarea name="description" rows="3"><?= h($row['description']) ?></textarea>
                        <div class="item-edit-actions">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                            <a href="actions/projects_delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus proyek ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
                <div class="item-edit-card">
                    <form action="actions/projects_save.php" method="POST">
                        <input type="hidden" name="id" value="0">
                        <label>+ Tambah Proyek Baru</label>
                        <input type="text" name="title" placeholder="Judul Proyek" required>
                        <input type="text" name="subtitle" placeholder="Tech Stack" required>
                        <input type="text" name="period" placeholder="Periode" required>
                        <textarea name="description" rows="2" placeholder="Deskripsi"></textarea>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                    </form>
                </div>
            </section>

        </div>
    </div>

</body>
</html>

# Aplikasi CV Multi-User (UAS Pemrograman Internet)

Aplikasi CV yang telah disempurnakan menjadi aplikasi dengan **Front End**, **Back End**,
dan mendukung **multi user** — setiap user punya CV publik sendiri di URL `/project_cv/{username}`,
dan seorang Admin mengatur CV mana yang tampil sebagai default.

## Nama & Identitas
- Nama: Muhammad Taufik Rahmatulloh
- NIM: 301230042

## Teknologi
- PHP 8 (native, tanpa framework)
- MySQL / MariaDB
- Session-based authentication (`password_hash` / `password_verify`)
- Apache `mod_rewrite` untuk pretty URL

## Struktur URL (sesuai soal)
| URL | Keterangan |
|---|---|
| `http://localhost/project_cv` | CV default yang ditentukan Admin |
| `http://localhost/project_cv/login.php` | Login untuk user |
| `http://localhost/project_cv/register.php` | Daftar akun baru (bonus, di luar contoh soal) |
| `http://localhost/project_cv/{username}` | CV publik milik user tsb, misal `/project_cv/muhammad_taufik` |
| `http://localhost/project_cv/Admin` | Login khusus Admin |

## Struktur Folder
```
project_cv/
├── index.php              # CV default (root)
├── show_cv.php             # CV per-username (dipanggil oleh .htaccess)
├── login.php / register.php / logout.php
├── dashboard.php            # Edit CV milik user yang login
├── router.php                # HANYA untuk testing via php -S (built-in server)
├── .htaccess                  # Pretty URL untuk Apache/XAMPP (dipakai saat production)
├── schema.sql                  # Struktur tabel + data awal (2 user + 1 admin demo)
├── includes/
│   ├── db.php                    # Koneksi database
│   └── auth.php                   # Helper session login (user & admin)
├── actions/                        # Simpan/hapus data CV milik user yang login
│   ├── profile_save.php
│   ├── education_save.php / education_delete.php
│   ├── experience_save.php / experience_delete.php
│   ├── skills_save.php / skills_delete.php
│   └── projects_save.php / projects_delete.php
├── Admin/
│   ├── index.php                  # Login Admin
│   ├── dashboard.php               # Kelola user + set CV default
│   ├── logout.php
│   └── actions/
│       ├── set_default.php          # Jadikan CV user tertentu sebagai default
│       ├── create_user.php           # Admin membuat akun user baru
│       └── delete_user.php            # Hapus user (cascade hapus CV-nya)
├── templates/
│   └── cv_template.php              # Template tampilan CV (dipakai index.php & show_cv.php)
└── assets/css/style.css              # Desain CV (dari Tugas 1 & 2) + tambahan navbar/admin/auth
```

## Akun Demo (dari schema.sql)
| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| User | `muhammad_taufik` | `taufik123` |
| User | `budi_santoso` | `budi1234` |

## Cara Menjalankan di XAMPP

1. **Import database**: buka phpMyAdmin → Import → pilih `schema.sql`. Ini otomatis membuat
   database `project_cv` beserta tabel dan 3 akun demo.

2. **Taruh folder** `project_cv` ke `C:\xampp\htdocs\project_cv` (pastikan file `index.php` ada
   langsung di dalam folder `project_cv`, bukan di dalam sub-folder lagi).

3. **Cek koneksi database** di `includes/db.php` (default XAMPP: user `root`, password kosong — sudah sesuai).

4. **Aktifkan mod_rewrite** (wajib, agar URL `/project_cv/{username}` bisa jalan):
   - Buka `C:\xampp\apache\conf\httpd.conf`
   - Pastikan baris berikut **tidak** diawali tanda pagar (`#`):
     ```
     LoadModule rewrite_module modules/mod_rewrite.so
     ```
   - Cari bagian `<Directory "C:/xampp/htdocs">` dan pastikan:
     ```
     AllowOverride All
     ```
   - Simpan, lalu **restart Apache** dari XAMPP Control Panel.

5. Buka di browser:
   - `http://localhost/project_cv` → CV default
   - `http://localhost/project_cv/login.php` → login user
   - `http://localhost/project_cv/muhammad_taufik` → CV milik user tsb
   - `http://localhost/project_cv/Admin` → login admin (admin/admin123)

## Alur Penggunaan

**Sebagai User:**
1. Daftar di `register.php` atau minta Admin membuatkan akun.
2. Login di `login.php` → masuk ke `dashboard.php`.
3. Isi/ubah data CV (profil, pendidikan, pengalaman, skill, proyek).
4. CV langsung bisa diakses publik di `/project_cv/{username}`.

**Sebagai Admin:**
1. Login di `Admin/index.php` (akun terpisah dari user biasa, role `admin`).
2. Di dashboard: lihat semua user, **jadikan salah satu CV sebagai default** (yang tampil di `/project_cv`),
   tambah user baru, atau hapus user.

## Keamanan
- Password disimpan dalam bentuk hash (`password_hash`, bcrypt), bukan plain text.
- Semua query menggunakan **prepared statement** (mysqli) untuk mencegah SQL Injection.
- Setiap aksi edit/hapus data CV memvalidasi bahwa data tersebut **milik user yang sedang login**
  (`WHERE id=? AND user_id=?`), sehingga user tidak bisa mengedit/menghapus CV user lain.
- Halaman `dashboard.php` dan `Admin/dashboard.php` dilindungi session — otomatis redirect ke
  halaman login jika belum login / bukan admin.

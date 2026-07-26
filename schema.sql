-- schema.sql
-- Skema database untuk Aplikasi CV Multi-User (UAS Pemrograman Internet)
-- Jalankan lewat phpMyAdmin (tab Import) atau: mysql -u root project_cv < schema.sql

CREATE DATABASE IF NOT EXISTS project_cv;
USE project_cv;

-- ============ Tabel Users (akun login: admin & user biasa) ============
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,   -- dipakai sebagai URL: /project_cv/{username}
    password VARCHAR(255) NOT NULL,          -- disimpan dalam bentuk hash (password_hash)
    full_name VARCHAR(150) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============ Tabel Settings (dipakai Admin, misal: default CV yang tampil di root) ============
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL
);

-- ============ Tabel profil CV (1 baris per user) ============
CREATE TABLE IF NOT EXISTS profile (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    headline VARCHAR(200) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    location VARCHAR(150) NOT NULL,
    summary TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_profile (user_id)
);

-- ============ Tabel pendidikan ============
CREATE TABLE IF NOT EXISTS education (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    institution VARCHAR(200) NOT NULL,
    subtitle VARCHAR(200) NOT NULL,
    period VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============ Tabel pengalaman kerja ============
CREATE TABLE IF NOT EXISTS experience (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    position VARCHAR(200) NOT NULL,
    company VARCHAR(200) NOT NULL,
    period VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============ Tabel skill ============
CREATE TABLE IF NOT EXISTS skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    category VARCHAR(150) NOT NULL,
    tags VARCHAR(500) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============ Tabel proyek ============
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(200) NOT NULL,
    period VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================== SEED DATA ==================

-- Akun admin (username: admin / password: admin123)
-- Akun user demo 1 (username: muhammad_taufik / password: taufik123)
-- Akun user demo 2 (username: budi_santoso / password: budi1234) - untuk menunjukkan fitur multi-user
-- Password di-hash dengan password_hash() PHP (bcrypt), hash di bawah = hasil hash dari password di atas.
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$i5b28UBLWE1VNzrL3wMyDeqqctFZfb9qPcMief7BOM4VjmDwpYONS', 'Administrator', 'admin'),
('muhammad_taufik', '$2y$10$E/Y4UStmnNLxfnZrih89FepMZGmE/PHQEoM2CjXTRQZ1jRs6bEeFK', 'Muhammad Taufik Rahmatulloh', 'user'),
('budi_santoso', '$2y$10$e7h/tctHEOvK6l8TeCQ2xuzPH5ZYPD7roIkQmvZEddreKceQjGZY6', 'Budi Santoso', 'user');

-- Set default CV yang tampil di halaman root (/project_cv)
INSERT INTO settings (setting_key, setting_value) VALUES
('default_username', 'muhammad_taufik');

-- Data CV untuk user muhammad_taufik (user_id = 2)
INSERT INTO profile (user_id, headline, email, phone, location, summary) VALUES
(2, 'Full Stack Developer | Web Designer | Technology Enthusiast',
 'muhammadtaufikrahmatullah@email.com', '+62 8123-1253-0271', 'Bandung, Indonesia',
 'Seorang developer berpengalaman dengan keahlian dalam pengembangan web full-stack menggunakan teknologi modern. Memiliki passion tinggi dalam menciptakan solusi inovatif dan user-friendly interfaces. Komitmen terhadap best practices dalam coding dan continuous learning untuk mengikuti perkembangan teknologi terkini.');

INSERT INTO education (user_id, institution, subtitle, period, description, sort_order) VALUES
(2, 'Universitas Bale Bandung', 'Fakultas Teknologi Informasi', '2023 - 2027',
 'Program Studi: Teknik Informatika | GPA: 3.75/4.0. Fokus pada Web Development, Database Management, dan Software Engineering.', 1),
(2, 'Sertifikasi Profesional', 'Google Developer Associate', '2023',
 'Certified dalam Cloud Development dan Web Technologies', 2);

INSERT INTO experience (user_id, position, company, period, description, sort_order) VALUES
(2, 'Junior Full Stack Developer', 'PT. Digital Solutions Indonesia', 'Jan 2026 - Present',
 'Mengembangkan aplikasi web responsif menggunakan React.js dan Node.js. Mengimplementasikan REST API dan integrasi database.', 1),
(2, 'Web Developer Intern', 'Startup Tech Labs Jakarta', '2025',
 'Mengembangkan landing page dan dashboard menggunakan HTML, CSS, dan JavaScript.', 2);

INSERT INTO skills (user_id, category, tags, sort_order) VALUES
(2, 'Frontend', 'React.js, HTML/CSS, JavaScript, Tailwind CSS', 1),
(2, 'Backend', 'Node.js, Express.js, PHP, Python', 2),
(2, 'Database', 'MySQL, PostgreSQL, MongoDB', 3),
(2, 'Tools & Platforms', 'Git, GitHub, Docker', 4);

INSERT INTO projects (user_id, title, subtitle, period, description, sort_order) VALUES
(2, 'E-Commerce Platform', 'React.js + Node.js + MongoDB', '2026',
 'Platform e-commerce lengkap dengan fitur shopping cart dan payment gateway.', 1),
(2, 'Portfolio Website', 'Next.js + Tailwind CSS', '2026',
 'Website portfolio personal dengan desain modern dan responsif.', 2);

-- Data CV singkat untuk user demo kedua: budi_santoso (user_id = 3)
-- Menunjukkan bahwa aplikasi mendukung banyak user (multi-user) dengan CV masing-masing.
INSERT INTO profile (user_id, headline, email, phone, location, summary) VALUES
(3, 'UI/UX Designer | Front-End Enthusiast',
 'budi.santoso@email.com', '+62 813-9988-7766', 'Yogyakarta, Indonesia',
 'Desainer UI/UX dengan ketertarikan besar pada pengembangan front-end. Senang membangun antarmuka yang bersih, mudah digunakan, dan estetis.');

INSERT INTO education (user_id, institution, subtitle, period, description, sort_order) VALUES
(3, 'Universitas Gadjah Mada', 'Fakultas Ilmu Komputer', '2022 - 2026',
 'Program Studi: Sistem Informasi, fokus pada Human-Computer Interaction.', 1);

INSERT INTO experience (user_id, position, company, period, description, sort_order) VALUES
(3, 'UI/UX Designer', 'Kreasi Digital Studio', '2025 - Present',
 'Merancang wireframe, prototype, dan desain visual untuk berbagai aplikasi web dan mobile klien.', 1);

INSERT INTO skills (user_id, category, tags, sort_order) VALUES
(3, 'Design', 'Figma, Adobe XD, Wireframing, Prototyping', 1),
(3, 'Frontend', 'HTML/CSS, JavaScript, Tailwind CSS', 2);

INSERT INTO projects (user_id, title, subtitle, period, description, sort_order) VALUES
(3, 'Mobile Banking App Redesign', 'Figma + Design System', '2026',
 'Redesign antarmuka aplikasi mobile banking untuk meningkatkan kemudahan penggunaan.', 1);

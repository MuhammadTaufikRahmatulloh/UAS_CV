<?php
// router.php
// Dipakai HANYA untuk testing lokal dengan PHP built-in server:
//   php -S localhost:8000 router.php
// Meniru perilaku .htaccess (yang dipakai saat production di Apache/XAMPP).

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$path = ltrim($uri, '/');

// Jika file/folder sungguhan ada, biarkan PHP built-in server menanganinya
if ($path !== '' && (is_file(__DIR__ . '/' . $path) || is_dir(__DIR__ . '/' . $path))) {
    return false;
}

// Root -> index.php
if ($path === '' || $path === 'index.php') {
    require __DIR__ . '/index.php';
    return true;
}

// Selain itu anggap sebagai username -> show_cv.php
$_GET['username'] = $path;
require __DIR__ . '/show_cv.php';
return true;

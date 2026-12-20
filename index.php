<?php

session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Membuat objek database
$db = new Database();

// Membaca alamat URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar halaman yang diizinkan

$routes = [
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",

    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php"
];

// Halaman yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus"
];

$routeKey = $module . "/" . $page;

// Memeriksa login untuk halaman yang dilindungi
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Proses hapus sebelum header ditampilkan
if ($routeKey === "artikel/hapus" && isset($routes[$routeKey])) {
    require $routes[$routeKey];
    exit;
}

// Memanggil template header
include __DIR__ . "/template/header.php";

// Menentukan halaman
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil template footer
include __DIR__ . "/template/footer.php";

?>
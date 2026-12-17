<?php
session_start();   // Praktikum 11: harus paling awal, sebelum ada output
ob_start();

require_once __DIR__ . "/helpers/functions.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "dashboard";
$page = $segments[1] ?? "index";

/*
 * Whitelist route:
 * URL hanya dapat memanggil file yang didaftarkan di array ini.
 */
$routes = [
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "home/index" => __DIR__ . "/module/home/index.php",
    "profil/index" => __DIR__ . "/module/profil/index.php",
    "profil/akun" => __DIR__ . "/module/profil/akun.php",
    "kontak/index" => __DIR__ . "/module/kontak/index.php",
    "user/list" => __DIR__ . "/module/user/list.php",
    "user/add" => __DIR__ . "/module/user/add.php",
    "user/edit" => __DIR__ . "/module/user/edit.php",
    "user/delete" => __DIR__ . "/module/user/delete.php",
    // Praktikum 12
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/form.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/form.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/form.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/form.php",
    // Praktikum 11
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
];

$protectedRoutes = [
    "dashboard/index",
    "profil/akun",
    "user/add",
    "user/edit",
    "user/delete",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "kategori/tambah",
    "kategori/ubah",
];

$roleRoutes = [
    "admin/kelola" => "admin",
];

$routeKey = $module . "/" . $page;
$pageTitle = "Aplikasi Data Barang";

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if (isset($roleRoutes[$routeKey])) {
    Auth::requireRole($roleRoutes[$routeKey]);
}

require_once __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    require __DIR__ . "/module/system/404.php";
}

require_once __DIR__ . "/template/footer.php";
ob_end_flush();

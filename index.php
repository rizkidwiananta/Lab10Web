<?php
require_once __DIR__ . "/helpers/functions.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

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
    "kontak/index" => __DIR__ . "/module/kontak/index.php",
    "user/list" => __DIR__ . "/module/user/list.php",
    "user/add" => __DIR__ . "/module/user/add.php",
    "user/edit" => __DIR__ . "/module/user/edit.php",
    "user/delete" => __DIR__ . "/module/user/delete.php",
];

$routeKey = $module . "/" . $page;
$pageTitle = "Aplikasi Data Barang";

require_once __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    require __DIR__ . "/module/system/404.php";
}

require_once __DIR__ . "/template/footer.php";

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? "Aplikasi Data Barang", ENT_QUOTES, "UTF-8"); ?></title>
    <link rel="stylesheet" href="/lab10_php_oop/assets/css/style.css">
</head>
<body>
<div class="container">
    <header class="header">
        <h1>Aplikasi Data Barang</h1>
        <p>Praktikum 10 - PHP OOP dan Framework Modular</p>
    </header>
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main class="content">

<?php
$pageTitle = "Dashboard";
$user = Auth::user();
?>
<section>
    <h2>Dashboard</h2>

    <p>
        Selamat datang, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
    </p>
    <p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>

    <p>
        Aplikasi ini mengintegrasikan CRUD Praktikum 9
        dengan PHP OOP, class library, dan routing modular Praktikum 10,
        serta autentikasi dan manajemen sesi Praktikum 11.
    </p>

    <p><a href="/lab10_php_oop/auth/logout">Logout</a></p>
</section>

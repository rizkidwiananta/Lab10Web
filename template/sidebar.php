<nav class="navbar">
    <a href="/lab10_php_oop/home">Home</a>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard">Dashboard</a>
<?php endif; ?>
    <a href="/lab10_php_oop/profil">Profil</a>
    <a href="/lab10_php_oop/kontak">Kontak</a>
    <a href="/lab10_php_oop/user/list">Data Barang</a>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/user/add">Tambah Barang</a>
    <a href="/lab10_php_oop/profil/akun">Akun Saya</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
    <a href="/lab10_php_oop/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
<?php endif; ?>
    <a href="/lab10_php_oop/artikel/index">Artikel</a>
    <a href="/lab10_php_oop/kategori/index">Kategori</a>
    <a href="/lab10_php_oop/artikel/api-demo">Demo API</a>
    <a href="/lab10_php_oop/form_input.php">Latihan Form</a>
    <a href="/lab10_php_oop/mobil.php">Latihan Mobil</a>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/auth/logout">Logout (<?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?>)</a>
<?php else: ?>
    <a href="/lab10_php_oop/auth/login">Login</a>
    <a href="/lab10_php_oop/auth/register">Registrasi</a>
<?php endif; ?>
</nav>

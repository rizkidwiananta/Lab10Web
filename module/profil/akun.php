<?php
$pageTitle = "Akun Saya";
$user = Auth::user();
?>
<section class="card">
    <h2>Profil Akun</h2>
    <table class="tabel-profil">
        <tr><th>Nama</th><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
        <tr><th>Role</th><td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
    </table>
</section>

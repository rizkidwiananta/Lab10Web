<?php
$pageTitle = "Kelola Pengguna";
Auth::requireRole("admin");

try {
    $db = new Database();
    $users = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
    $pesan = "Gagal mengambil data pengguna.";
}
?>
<section>
    <h2>Kelola Pengguna (Admin)</h2>
    <?php if (!empty($pesan)): ?>
        <p style="color: red;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr><th>No.</th><th>Nama</th><th>Email</th><th>Role</th></tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="4" align="center">Belum ada pengguna.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($users as $u): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>

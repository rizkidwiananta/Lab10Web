<?php
$pageTitle = "Daftar Artikel";
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
$db = new Database();
$artikel = $db->getAllArtikel();
?>
<section>
    <h2>Daftar Artikel</h2>
    <p><a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Isi</th><th>Aksi</th></tr>
        <?php foreach ($artikel as $a): ?>
        <tr>
            <td><?= $e($a["judul"]) ?></td><td><?= $e($a["kategori"]) ?></td><td><?= $e($a["status"]) ?></td>
            <td><?= $e($a["tag"]) ?></td><td><?= nl2br($e($a["isi"])) ?></td>
            <td>
            <?php if (Auth::check()): ?>
                <a href="/lab10_php_oop/artikel/ubah?id=<?= (int) $a["id"] ?>">Ubah</a>
                <form action="/lab10_php_oop/artikel/hapus" method="POST" style="display:inline" onsubmit="return confirm('Hapus artikel ini?');">
                    <input type="hidden" name="id" value="<?= (int) $a["id"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$artikel): ?><tr><td colspan="6">Belum ada artikel.</td></tr><?php endif; ?>
    </table>
</section>

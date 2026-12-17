<?php
$pageTitle = "Kategori";
$db = new Database();
?>
<section>
    <h2>Kategori</h2>
    <p><a href="/lab10_php_oop/kategori/tambah">+ Tambah Kategori</a></p>
    <ul>
    <?php foreach ($db->getAllKategori() as $k): ?>
        <li><?= htmlspecialchars($k["nama"], ENT_QUOTES, "UTF-8") ?>
            <?php if (Auth::check()): ?><a href="/lab10_php_oop/kategori/ubah?id=<?= (int) $k["id"] ?>">Ubah</a><?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
</section>

<?php
try {
    $db = new Database();
    $barang = $db->getAllBarang();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $barang = [];
    $pesan = "Gagal mengambil data barang.";
}

$pesan = $_SESSION["pesan"] ?? ($pesan ?? "");
unset($_SESSION["pesan"]);
?>
<section>
    <h2>Data Barang</h2>
    <p>Berikut adalah daftar barang yang tersimpan di database.</p>

    <?php if ($pesan !== ""): ?>
        <p style="color: red;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <?php if (Auth::check()): ?>
        <p><a href="/lab10_php_oop/user/add">+ Tambah Barang</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No.</th>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($barang)): ?>
            <tr><td colspan="8" align="center">Belum ada data barang.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($barang as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?php if (!empty($row["gambar"]) && is_file(__DIR__ . "/../../" . $row["gambar"])): ?>
                            <img src="/lab10_php_oop/<?= htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8"); ?>" alt="Gambar barang" width="70">
                        <?php else: ?>
                            Tidak ada gambar
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?= formatRupiah($row["harga_beli"]); ?></td>
                    <td><?= formatRupiah($row["harga_jual"]); ?></td>
                    <td><?= (int) $row["stok"]; ?></td>
                    <td>
                        <?php if (Auth::check()): ?>
                        <a href="/lab10_php_oop/user/edit?id=<?= (int) $row["id_barang"]; ?>">Ubah</a>
                        <form action="/lab10_php_oop/user/delete" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                            <input type="hidden" name="id" value="<?= (int) $row["id_barang"]; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                        <?php else: ?>
                            <em>Login untuk mengubah</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>

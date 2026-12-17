<?php
$pageTitle = "Demo API";
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>
<section class="card">
    <h2>Tambah Barang lewat API</h2>
    <form id="form-artikel" class="auth-form" data-csrf="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
        <label>Nama Barang</label>
        <input type="text" id="nama" maxlength="30" required>
        <label>Kategori</label>
        <select id="kategori" required>
            <option value="Komputer">Komputer</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Hand Phone">Hand Phone</option>
        </select>
        <label>Harga Beli</label>
        <input type="number" id="harga_beli" min="0" required>
        <label>Harga Jual</label>
        <input type="number" id="harga_jual" min="0" required>
        <label>Stok</label>
        <input type="number" id="stok" min="0" required>
        <button type="submit">Simpan Barang</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>

    <h2>Daftar Barang dari API</h2>
    <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</section>
<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>

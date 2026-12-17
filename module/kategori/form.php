<?php
$db = new Database();
$ubah = $page === "ubah";
$id = (int) ($_GET["id"] ?? 0);
$semua = array_column($db->getAllKategori(), "nama", "id");
if ($ubah && !isset($semua[$id])) {
    http_response_code(404);
    echo "<p>Kategori tidak ditemukan.</p>";
    return;
}
$pageTitle = $ubah ? "Ubah Kategori" : "Tambah Kategori";
$nama = $ubah ? $semua[$id] : "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim((string) ($_POST["nama"] ?? ""));
    if ($nama === "" || strlen($nama) > 50) {
        $error = "Nama wajib diisi (maksimal 50 karakter).";
    } else {
        try {
            $ubah ? $db->updateKategori($id, $nama) : $db->insertKategori($nama);
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = "Gagal menyimpan. Nama kategori mungkin sudah ada.";
        }
    }
}
$form = new Form("", "Simpan");
$form->addField("nama", "Nama Kategori", "text", [], ["value" => $nama]);
?>
<section>
    <h2><?= $pageTitle ?></h2>
    <p style="color:red"><?= $error ?></p>
    <?php $form->displayForm(); ?>
</section>

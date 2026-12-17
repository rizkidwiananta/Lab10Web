<?php
// Dipakai oleh route artikel/tambah dan artikel/ubah
$db = new Database();
$ubah = $page === "ubah";
$id = (int) ($_GET["id"] ?? 0);
$lama = $ubah ? $db->getArtikel($id) : null;
if ($ubah && !$lama) {
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}
$pageTitle = $ubah ? "Ubah Artikel" : "Tambah Artikel";
$kategori = array_column($db->getAllKategori(), "nama", "id");
$status = ["draft" => "Draft", "terbit" => "Terbit"];
$tags = ["PHP" => "PHP", "MySQL" => "MySQL", "JavaScript" => "JavaScript"];
$v = $lama ?? ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => "", "isi" => ""];
$v["tag"] = array_filter(explode(",", $v["tag"]));
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["judul", "kategori_id", "status", "isi"] as $k) {
        $v[$k] = trim((string) ($_POST[$k] ?? ""));
    }
    $v["tag"] = array_intersect((array) ($_POST["tag"] ?? []), array_keys($tags));
    if ($v["judul"] === "" || strlen($v["judul"]) > 150) $errors[] = "Judul wajib diisi (maksimal 150 karakter).";
    if (!isset($kategori[$v["kategori_id"]])) $errors[] = "Pilih kategori.";
    if (!isset($status[$v["status"]])) $errors[] = "Pilih status.";
    if ($v["isi"] === "") $errors[] = "Isi wajib diisi.";

    if (!$errors) {
        $data = array_merge($v, ["tag" => implode(",", $v["tag"])]);
        $ubah ? $db->updateArtikel($id, $data) : $db->insertArtikel($data);
        header("Location: /lab10_php_oop/artikel/index");
        exit;
    }
}

$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], ["value" => $v["judul"]]);
$form->addField("kategori_id", "Kategori", "select", $kategori, ["value" => $v["kategori_id"]]);
$form->addField("status", "Status", "radio", $status, ["value" => $v["status"]]);
$form->addField("tag", "Tag", "checkbox", $tags, ["value" => $v["tag"]]);
$form->addField("isi", "Isi", "textarea", [], ["value" => $v["isi"]]);
?>
<section>
    <h2><?= $pageTitle ?></h2>
    <?php foreach ($errors as $err): ?><p style="color:red"><?= $err ?></p><?php endforeach; ?>
    <?php if (!$kategori): ?><p>Tambahkan <a href="/lab10_php_oop/kategori/tambah">kategori</a> terlebih dahulu.</p><?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

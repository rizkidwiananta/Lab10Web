<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$error = "";

if (!$id) {
    http_response_code(404);
    echo "<p>ID barang tidak valid.</p>";
    return;
}

try {
    $db = new Database();
    $data = $db->getBarang((int) $id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $data = null;
    $error = "Data barang tidak dapat dimuat.";
}

if (!$data) {
    http_response_code(404);
    echo "<p>Data barang tidak ditemukan.</p>";
    return;
}

$values = [
    "nama" => $data["nama"],
    "kategori" => $data["kategori"],
    "harga_beli" => $data["harga_beli"],
    "harga_jual" => $data["harga_jual"],
    "stok" => $data["stok"],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $key => $_value) {
        $values[$key] = trim((string) ($_POST[$key] ?? ""));
    }

    if (
        $values["nama"] === "" ||
        $values["kategori"] === "" ||
        !is_numeric($values["harga_beli"]) ||
        !is_numeric($values["harga_jual"]) ||
        !ctype_digit($values["stok"])
    ) {
        $error = "Mohon isi semua data dengan benar.";
    } else {
        $gambar = $data["gambar"];
        if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES["file_gambar"]["error"] !== UPLOAD_ERR_OK) {
                $error = "Gagal mengunggah gambar.";
            } elseif ($_FILES["file_gambar"]["size"] > 2 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 2 MB.";
            } else {
                $info = getimagesize($_FILES["file_gambar"]["tmp_name"]);
                $types = ["image/jpeg" => "jpg", "image/png" => "png", "image/gif" => "gif", "image/webp" => "webp"];
                $mime = $info["mime"] ?? "";
                if ($info === false || !isset($types[$mime])) {
                    $error = "Format gambar harus JPG, PNG, GIF, atau WEBP.";
                } else {
                    $folder = __DIR__ . "/../../gambar/";
                    if (!is_dir($folder)) mkdir($folder, 0755, true);
                    $fileName = uniqid("barang_", true) . "." . $types[$mime];
                    if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $folder . $fileName)) {
                        if (!empty($gambar) && is_file(__DIR__ . "/../../" . $gambar)) {
                            unlink(__DIR__ . "/../../" . $gambar);
                        }
                        $gambar = "gambar/" . $fileName;
                    } else {
                        $error = "Gagal menyimpan gambar.";
                    }
                }
            }
        }

        if ($error === "") {
            $saved = $db->updateBarang(
                (int) $id,
                $values["nama"],
                $values["kategori"],
                $gambar,
                (float) $values["harga_beli"],
                (float) $values["harga_jual"],
                (int) $values["stok"]
            );
            if ($saved) {
                $_SESSION["pesan"] = "Data barang berhasil diperbarui.";
                header("Location: /lab10_php_oop/user/list");
                exit;
            }
            $error = "Gagal memperbarui data barang.";
        }
    }
}

$form = new Form("", "Simpan Perubahan");
$form->addField("nama", "Nama Barang", "text", [], ["required" => true, "value" => $values["nama"]]);
$form->addField("kategori", "Kategori", "select", ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"], ["required" => true, "value" => $values["kategori"]]);
$form->addField("harga_beli", "Harga Beli", "text", [], ["required" => true, "value" => $values["harga_beli"]]);
$form->addField("harga_jual", "Harga Jual", "text", [], ["required" => true, "value" => $values["harga_jual"]]);
$form->addField("stok", "Stok", "text", [], ["required" => true, "value" => $values["stok"]]);
$form->addField("file_gambar", "Ganti Gambar (Opsional)", "file", [], ["accept" => "image/jpeg,image/png,image/gif,image/webp"]);
?>
<section>
    <h2>Ubah Barang</h2>
    <?php if ($error !== ""): ?>
        <p style="color: red"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>
    <p>Gambar Saat Ini:</p>
    <?php if (!empty($data["gambar"])): ?>
        <img src="/lab10_php_oop/<?= htmlspecialchars($data["gambar"], ENT_QUOTES, "UTF-8"); ?>" alt="Gambar barang" width="100">
    <?php else: ?>
        <p>Belum ada gambar</p>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>

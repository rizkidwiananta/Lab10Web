<?php
require_once __DIR__ . "/class/Form.php";
$submitted = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submitted = [
        "nama" => trim((string) ($_POST["nama"] ?? "")),
        "email" => trim((string) ($_POST["email"] ?? "")),
        "pass" => trim((string) ($_POST["pass"] ?? "")),
        "tanggal_lahir" => trim((string) ($_POST["tanggal_lahir"] ?? "")),
        "jenis_kelamin" => trim((string) ($_POST["jenis_kelamin"] ?? "")),
        "agama" => trim((string) ($_POST["agama"] ?? "")),
        "hobi" => $_POST["hobi"] ?? [],
        "alamat" => trim((string) ($_POST["alamat"] ?? "")),
    ];
}

$values = $submitted ?? [
    "nama" => "", "email" => "", "pass" => "", "tanggal_lahir" => "",
    "jenis_kelamin" => "", "agama" => "Islam", "hobi" => [], "alamat" => "",
];
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "value" => $values["nama"]]);
$form->addField("email", "Email", "text", [], ["required" => true, "value" => $values["email"]]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true, "value" => $values["tanggal_lahir"]]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true, "value" => $values["jenis_kelamin"]]);
$form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"], ["required" => true, "value" => $values["agama"]]);
$form->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"], ["value" => $values["hobi"]]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["required" => true, "value" => $values["alamat"]]);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Form Mahasiswa</title></head><body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
<?php if ($submitted): ?>
    <h3>Data yang diterima</h3>
    <p>Nama: <?= $e($submitted["nama"]); ?></p>
    <p>Email: <?= $e($submitted["email"]); ?></p>
    <p>Tanggal Lahir: <?= $e($submitted["tanggal_lahir"]); ?></p>
    <p>Jenis Kelamin: <?= $e($submitted["jenis_kelamin"]); ?></p>
    <p>Agama: <?= $e($submitted["agama"]); ?></p>
    <p>Hobi: <?= $e(implode(", ", $submitted["hobi"])); ?></p>
    <p>Alamat: <?= nl2br($e($submitted["alamat"])); ?></p>
<?php endif; ?>
</body></html>

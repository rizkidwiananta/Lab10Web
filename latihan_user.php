<?php
// Latihan 3 Praktikum 10: database latihan_oop
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
$pesan = "";
$users = [];
try {
    $db = new Database("latihan_oop");
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus"])) {
            $pesan = $db->deleteUser((int) $_POST["hapus"]) ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
            }
        }
    }
    $users = $db->query("SELECT id, nama, email FROM users")->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan database (email mungkin sudah dipakai).";
}
$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Latihan User</title></head><body>
<h2>Latihan Class Database</h2>
<p><?= $e($pesan) ?></p>
<?php $form->displayForm(); ?>
<ul>
<?php foreach ($users as $u): ?>
    <li><?= $e($u["nama"]) ?> (<?= $e($u["email"]) ?>)
        <form method="post" style="display:inline"><button name="hapus" value="<?= (int) $u["id"] ?>">Hapus</button></form>
    </li>
<?php endforeach; ?>
</ul>
</body></html>

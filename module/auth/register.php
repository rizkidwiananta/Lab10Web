<?php
$pageTitle = "Registrasi";
$pesan = "";
$sukses = false;
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sukses = $db->registerUser($nama, $email, $hash);
                $pesan = $sukses
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
                if ($sukses) {
                    $nama = "";
                    $email = "";
                }
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<section class="card">
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ""): ?>
        <p style="color: <?= $sukses ? "green" : "red" ?>;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <form method="post" class="auth-form">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        <label>Password</label>
        <input type="password" name="password" minlength="8" required>
        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" minlength="8" required>
        <button type="submit">Daftar</button>
    </form>
    <p><a href="/lab10_php_oop/auth/login">Sudah punya akun? Login</a></p>
</section>

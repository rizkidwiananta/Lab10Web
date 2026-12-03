<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<p>Metode permintaan tidak diizinkan.</p>";
    return;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    echo "<p>ID barang tidak valid.</p>";
    return;
}

try {
    $db = new Database();
    $data = $db->getBarang((int) $id);
    $deleted = $data ? $db->deleteBarang((int) $id) : false;

    if ($deleted && !empty($data["gambar"])) {
        $location = __DIR__ . "/../../" . $data["gambar"];
        if (is_file($location)) unlink($location);
    }
    $db->close();
    $_SESSION["pesan"] = $deleted ? "Data barang berhasil dihapus." : "Data barang tidak ditemukan.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION["pesan"] = "Terjadi kesalahan saat menghapus data.";
}

header("Location: /lab10_php_oop/user/list");
exit;

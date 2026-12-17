<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');

function kirim($status, $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    if ($method === 'GET') {
        $db = new Database();
        kirim(200, ['success' => true, 'data' => $db->getAllBarang()]);
    }

    // Operasi tulis: wajib login dan token CSRF
    session_start();
    if (!isset($_SESSION['user'])) {
        kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        kirim(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }

    $db = new Database();
    $lama = null;
    if ($method !== 'POST') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            kirim(400, ['success' => false, 'message' => 'ID tidak valid']);
        }
        $lama = $db->getBarang($id);
        if (!$lama) {
            kirim(404, ['success' => false, 'message' => 'Data tidak ditemukan']);
        }
    }

    if ($method === 'DELETE') {
        $db->deleteBarang($id);
        if (!empty($lama['gambar']) && is_file(__DIR__ . '/../' . $lama['gambar'])) {
            unlink(__DIR__ . '/../' . $lama['gambar']);
        }
        kirim(200, ['success' => true, 'message' => 'Barang berhasil dihapus']);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirim(400, ['success' => false, 'message' => 'Body JSON tidak valid']);
    }
    // PATCH: field yang tidak dikirim memakai nilai lama
    if ($method === 'PATCH') {
        $input = array_merge($lama, $input);
    }

    $data = [];
    foreach (['nama', 'kategori', 'harga_beli', 'harga_jual', 'stok'] as $key) {
        $data[$key] = is_scalar($input[$key] ?? null) ? trim((string) $input[$key]) : '';
    }
    if ($data['nama'] === '' || strlen($data['nama']) > 30
        || !in_array($data['kategori'], ['Komputer', 'Elektronik', 'Hand Phone'], true)
        || !is_numeric($data['harga_beli']) || !is_numeric($data['harga_jual'])
        || !ctype_digit($data['stok'])) {
        kirim(400, ['success' => false, 'message' => 'Data wajib diisi dengan benar (nama maksimal 30 karakter)']);
    }

    if ($method === 'POST') {
        $db->insertBarang($data['nama'], $data['kategori'], '', (float) $data['harga_beli'],
            (float) $data['harga_jual'], (int) $data['stok'])
            or kirim(500, ['success' => false, 'message' => 'Gagal menyimpan barang']);
        kirim(201, ['success' => true, 'message' => 'Barang berhasil ditambahkan', 'id' => $db->getInsertId()]);
    }

    $db->updateBarang($id, $data['nama'], $data['kategori'], $lama['gambar'], (float) $data['harga_beli'],
        (float) $data['harga_jual'], (int) $data['stok'])
        or kirim(500, ['success' => false, 'message' => 'Gagal memperbarui barang']);
    kirim(200, ['success' => true, 'message' => 'Barang berhasil diperbarui']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}

<?php
class Database
{
    protected $conn;

    public function __construct($dbName = null)
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $dbName ?? $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang ORDER BY id_barang DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertBarang($nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, gambar, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssddi", $nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok);
        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang SET nama=?, kategori=?, gambar=?, harga_beli=?, harga_jual=?, stok=? WHERE id_barang=?"
        );
        $stmt->bind_param("sssddii", $nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok, $id);
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function get($id)
    {
        return $this->getBarang($id);
    }

    public function insert($nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok)
    {
        return $this->insertBarang($nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok);
    }

    public function update($id, $nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok)
    {
        return $this->updateBarang($id, $nama, $kategori, $gambar, $hargaBeli, $hargaJual, $stok);
    }

    public function delete($id)
    {
        return $this->deleteBarang($id);
    }

    public function getInsertId()
    {
        return $this->conn->insert_id;
    }

    // Latihan 3 Praktikum 10
    public function insertUser($nama, $email)
    {
        return $this->jalankan("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]);
    }

    public function deleteUser($id)
    {
        return $this->jalankan("DELETE FROM users WHERE id = ?", "i", [$id]);
    }

    private function jalankan($sql, $types, $params)
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }

    // Pengayaan: artikel dan kategori
    public function getAllArtikel()
    {
        return $this->conn->query("SELECT a.*, k.nama AS kategori FROM artikel a JOIN kategori k ON k.id = a.kategori_id ORDER BY a.id DESC")->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($d)
    {
        return $this->jalankan("INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)", "sisss", [$d["judul"], $d["kategori_id"], $d["status"], $d["tag"], $d["isi"]]);
    }

    public function updateArtikel($id, $d)
    {
        return $this->jalankan("UPDATE artikel SET judul=?, kategori_id=?, status=?, tag=?, isi=? WHERE id=?", "sisssi", [$d["judul"], $d["kategori_id"], $d["status"], $d["tag"], $d["isi"], $id]);
    }

    public function deleteArtikel($id)
    {
        return $this->jalankan("DELETE FROM artikel WHERE id = ?", "i", [$id]);
    }

    public function getAllKategori()
    {
        return $this->conn->query("SELECT id, nama FROM kategori ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
    }

    public function insertKategori($nama)
    {
        return $this->jalankan("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
    }

    public function updateKategori($id, $nama)
    {
        return $this->jalankan("UPDATE kategori SET nama=? WHERE id=?", "si", [$nama, $id]);
    }

    public function close()
    {
        $this->conn->close();
    }


    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user"; // role admin hanya diatur lewat phpMyAdmin
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users ORDER BY id ASC"
        );
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}

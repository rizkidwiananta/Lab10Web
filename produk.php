<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ",", ".") . "<br>";
        echo "Stok: " . $this->stok;
    }
}

$produk = new Produk("P001", "Laptop", 8500000, 10);
$produk->ubahHarga(9000000);
$produk->tambahStok(5);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Class Produk</title></head><body>
<h2>Pengayaan - Class Produk</h2><?php $produk->tampilkanInfo(); ?>
</body></html>

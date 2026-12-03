<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudi)
    {
        $this->programStudi = $programStudi;
    }
}

$mahasiswa = [
    new Mahasiswa("231001001", "Aulia", "Teknik Informatika"),
    new Mahasiswa("231001002", "Bima", "Sistem Informasi"),
    new Mahasiswa("231001003", "Citra", "Teknik Komputer"),
];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Class Mahasiswa</title></head><body>
<h2>Latihan 1 - Class Mahasiswa</h2>
<?php foreach ($mahasiswa as $index => $mhs): ?>
    <h3>Mahasiswa <?= $index + 1 ?></h3><?php $mhs->tampilkanData(); ?>
<?php endforeach; ?>
<?php $mahasiswa[0]->ubahProgramStudi("Informatika"); ?>
<h3>Mahasiswa pertama setelah perubahan</h3><?php $mahasiswa[0]->tampilkanData(); ?>
</body></html>

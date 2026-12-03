
<?php
$pageTitle = "Home";

$deskripsi = "Aplikasi Data Barang merupakan aplikasi berbasis web yang dibuat menggunakan PHP dan MySQL untuk mempermudah pengelolaan data barang, mulai dari menambah, melihat, mengubah, hingga menghapus data.";
?>

<section class="card">
    <h2>Selamat Datang di Aplikasi Data Barang</h2>

    <p>
        <?= htmlspecialchars(ringkasTeks($deskripsi, 100)); ?>
    </p>

    <p>
        Silakan gunakan menu navigasi untuk mengakses
        berbagai fitur yang tersedia.
    </p>
</section>

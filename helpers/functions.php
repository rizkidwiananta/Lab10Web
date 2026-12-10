
<?php

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}


function hitungDiskon($harga, $persentase) {
    $diskon = $harga * ($persentase / 100);
    return $harga - $diskon;
}


function validasiEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}


function ringkasTeks($teks, $maksimal = 50) {
    if (strlen($teks) > $maksimal) {
        return substr($teks, 0, $maksimal) . "...";
    }

    return $teks;
}

?>

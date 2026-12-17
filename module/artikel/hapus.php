<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<p>Metode permintaan tidak diizinkan.</p>";
    return;
}
$db = new Database();
$db->deleteArtikel((int) ($_POST["id"] ?? 0));
header("Location: /lab10_php_oop/artikel/index");
exit;

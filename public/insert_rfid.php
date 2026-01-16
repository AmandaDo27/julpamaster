<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/config.php';

// Pastikan data GET diterima
if (!isset($_GET['nokartu'])) {
    echo "No card data received";
    exit;
}

$nokartu = $_GET['nokartu'];

// Hapus data lama
mysqli_query($conn, "DELETE FROM tmprfid");

// Simpan data baru
$simpan = mysqli_query($conn, "INSERT INTO tmprfid (nokartu) VALUES('$nokartu')");

if ($simpan)
    echo "Berhasil menyimpan: $nokartu";
else
    echo "Gagal: " . mysqli_error($conn);
?>
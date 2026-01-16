<?php
include 'config.php';

// Ambil id_anak dari URL
$id_anak = $_GET['id_anak'] ?? '';

if ($id_anak == '') {
    die("ID anak tidak ditemukan.");
}

// Query data anak + kunjungan spesifik
$query = mysqli_query($conn, "
    SELECT a.id_anak, a.nama_anak, a.nama_ibu, 
           k.tanggal_kunjungan, k.berat_badan, k.tinggi_badan, 
           k.lingkar_kepala, k.status_gizi, k.catatan
    FROM data_anak a
    LEFT JOIN data_kunjungan k ON a.id_anak = k.id_anak
    WHERE a.id_anak = '$id_anak'
    ORDER BY k.tanggal_kunjungan ASC
");

// Set nama file berdasarkan nama anak
$anak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_anak FROM data_anak WHERE id_anak='$id_anak'"));
$nama_file = "rekam_medis_" . str_replace(" ", "_", $anak['nama_anak']) . ".xls";

// Header file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=$nama_file");
header("Pragma: no-cache");
header("Expires: 0");

// Header kolom
echo "ID Anak\tNama Anak\tNama Ibu\tTanggal Kunjungan\tBerat Badan (kg)\tTinggi Badan (cm)\tLingkar Kepala (cm)\tStatus Gizi\tCatatan\n";

// Loop dan cetak data
mysqli_data_seek($query, 0); // Reset pointer karena sebelumnya dipakai cek data anak

while ($row = mysqli_fetch_assoc($query)) {
    echo $row['id_anak'] . "\t" .
         $row['nama_anak'] . "\t" .
         $row['nama_ibu'] . "\t" .
         $row['tanggal_kunjungan'] . "\t" .
         $row['berat_badan'] . "\t" .
         $row['tinggi_badan'] . "\t" .
         $row['lingkar_kepala'] . "\t" .
         $row['status_gizi'] . "\t" .
         $row['catatan'] . "\n";
}

exit;
?>
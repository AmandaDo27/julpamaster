<?php
include 'config.php';

// Query semua data rekam medis
$query = mysqli_query($conn, "
    SELECT a.id_anak, a.nama_anak, a.nama_ibu,
           k.tanggal_kunjungan, k.berat_badan, k.tinggi_badan,
           k.lingkar_kepala, k.status_gizi, k.catatan
    FROM data_anak a
    LEFT JOIN (
        SELECT id_anak, tanggal_kunjungan, berat_badan, tinggi_badan,
               lingkar_kepala, status_gizi, catatan
        FROM data_kunjungan
        WHERE (id_anak, tanggal_kunjungan) IN (
            SELECT id_anak, MAX(tanggal_kunjungan)
            FROM data_kunjungan
            GROUP BY id_anak
        )
    ) k ON a.id_anak = k.id_anak
    ORDER BY a.id_anak DESC
");


// Set header agar langsung di-download sebagai file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=rekam_medis_anak.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Buat header kolom
echo "ID Anak\tNama Anak\tNama Ibu\tTanggal Kunjungan\tBerat Badan (kg)\tTinggi Badan (cm)\tLingkar Kepala (cm)\tStatus Gizi\tCatatan\n";

// Cetak data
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
<?php
include 'auth_check.php';
include 'config.php';


$id_kunjungan = $_GET['id_kunjungan'] ?? 0;

if ($id_kunjungan) {
    // Ambil id anak untuk redirect kembali ke detail anak
    $get = mysqli_query($conn, "SELECT id_anak FROM data_kunjungan WHERE id_kunjungan='$id_kunjungan'");
    $data = mysqli_fetch_assoc($get);
    $id_anak = $data['id_anak'] ?? 0;

    $delete = mysqli_query($conn, "DELETE FROM data_kunjungan WHERE id_kunjungan='$id_kunjungan'");

    if ($delete) {
        echo "<script>
            alert('Data kunjungan berhasil dihapus');
            window.location='detail_anak.php?id_anak=$id_anak';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data kunjungan');
            window.location='detail_anak.php?id_anak=$id_anak';
        </script>";
    }
} else {
    echo "<script>
        alert('ID kunjungan tidak ditemukan');
        window.location='rekam_medis.php';
    </script>";
}
?>

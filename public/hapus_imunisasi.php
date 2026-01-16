<?php
include 'auth_check.php';
include 'config.php';


$id_imunisasi = $_GET['id_imunisasi'] ?? 0;

if ($id_imunisasi) {
    // Ambil id anak untuk redirect kembali ke detail anak
    $get = mysqli_query($conn, "SELECT id_anak FROM jadwal_imunisasi WHERE id_imunisasi='$id_imunisasi'");
    $data = mysqli_fetch_assoc($get);
    $id_anak = $data['id_anak'] ?? 0;

    $delete = mysqli_query($conn, "DELETE FROM jadwal_imunisasi WHERE id_imunisasi='$id_imunisasi'");

    if ($delete) {
        echo "<script>
            alert('Data imunisasi berhasil dihapus');
            window.location='detail_anak.php?id_anak=$id_anak';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data imunisasi');
            window.location='detail_anak.php?id_anak=$id_anak';
        </script>";
    }
} else {
    echo "<script>
        alert('ID imunisasi tidak ditemukan');
        window.location='rekam_medis.php';
    </script>";
}
?>

<?php
include 'auth_check.php';
include 'config.php';


$id_anak = $_GET['id_anak'] ?? 0;

if ($id_anak) {
    // Hapus data kunjungan dan imunisasi terlebih dahulu (foreign key)
    mysqli_query($conn, "DELETE FROM data_kunjungan WHERE id_anak='$id_anak'");
    mysqli_query($conn, "DELETE FROM jadwal_imunisasi WHERE id_anak='$id_anak'");
    
    // Hapus data anak
    $delete = mysqli_query($conn, "DELETE FROM data_anak WHERE id_anak='$id_anak'");
    
    if ($delete) {
        echo "<script>
            alert('Data anak dan riwayat terkait berhasil dihapus');
            window.location='rekammedis.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data anak');
            window.location='rekammedis.php';
        </script>";
    }
} else {
    echo "<script>
        alert('ID anak tidak ditemukan');
        window.location='rekammedis.php';
    </script>";
}
?>

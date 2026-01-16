<?php
include 'config.php';

if (isset($_GET['nokartu'])) {
    $nokartu = mysqli_real_escape_string($conn, $_GET['nokartu']);

    // Cari data anak berdasarkan nokartu
    $sql = "SELECT * FROM data_anak WHERE nokartu = '$nokartu' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $id_anak = $data['id_anak'];

        // Tampilkan hasil dalam format JSON (bisa dibaca Arduino atau web)
        echo json_encode([
            "status" => "success",
            "id_anak" => $id_anak,
            "nama_anak" => $data['nama_anak'],
            "nama_ibu" => $data['nama_ibu'],
            "jenis_kelamin" => $data['jenis_kelamin'],
            "tanggal_lahir" => $data['tanggal_lahir']
        ]);
    } else {
        echo json_encode(["status" => "not_found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Parameter nokartu tidak ditemukan"]);
}
?>
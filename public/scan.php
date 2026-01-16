<?php
include 'auth_check.php';
include 'config.php';

// Ambil data scan TERBARU
$query = mysqli_query($conn, "SELECT * FROM tmprfid ORDER BY created_at DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

if ($data && !empty($data['nokartu'])) {
    $nokartu = $data['nokartu'];
    $qAnak = mysqli_query(
        $conn,
        "SELECT id_anak FROM data_anak WHERE nokartu='$nokartu'"
    );

    if ($anak = mysqli_fetch_assoc($qAnak)) {

        // Hapus setelah diproses
        mysqli_query($conn, "DELETE FROM tmprfid");

        header("Location: detail_anak.php?id_anak=" . $anak['id_anak']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Kartu</title>
    <link href="css/output.css" rel="stylesheet">
</head>

<body class="bg-white h-screen flex flex-col items-center justify-center font-inter relative">

    <!-- Kotak Utama -->
    <div class="bg-teal-300 w-[400px] h-[400px] rounded-[40px] flex items-center justify-center shadow-lg">
        <h2 class="text-xl font-bold text-center text-black tracking-wide">
            SCAN KARTU TERLEBIH DAHULU
        </h2>
    </div>

    <!-- Tombol Kembali -->
    <a href="logout.php"
        class="mt-8 bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-full shadow-md transition">
        Kembali
    </a>

    <script>
    // Perbarui otomatis setiap 2 detik untuk memeriksa kartu baru
    setInterval(() => {
        location.reload();
    }, 2000);
    </script>

</body>

</html>
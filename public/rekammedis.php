<?php
include 'auth_check.php';
include 'config.php';

// Tangkap input pencarian jika ada
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query gabungan data anak + data kunjungan terakhir
$sql = "
SELECT 
    a.id_anak,
    a.nokartu,
    a.nama_ibu,
    a.nama_anak,
    a.tanggal_lahir,
    TIMESTAMPDIFF(MONTH, a.tanggal_lahir, CURDATE()) AS umur,
    k.tanggal_kunjungan AS tanggal_terakhir,
    k.status_gizi
FROM data_anak AS a
LEFT JOIN (
    SELECT dk.id_anak, dk.tanggal_kunjungan, dk.status_gizi
    FROM data_kunjungan dk
    INNER JOIN (
        SELECT id_anak, MAX(tanggal_kunjungan) AS tanggal_terbaru
        FROM data_kunjungan
        GROUP BY id_anak
    ) AS latest 
    ON dk.id_anak = latest.id_anak AND dk.tanggal_kunjungan = latest.tanggal_terbaru
) AS k ON a.id_anak = k.id_anak
";


// Jika user mengetik nama anak, tambahkan WHERE
if (!empty($search)) {
    $sql .= " WHERE a.nama_anak LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$sql .= " ORDER BY a.id_anak ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekam Medis</title>
    <link href="css/output.css" rel="stylesheet">
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter relative transition-all duration-300">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">REKAM MEDIS</h2>

        <div class="flex items-center space-x-4">
            <a href="cekakun.php"
                class="bg-teal-400 hover:bg-teal-500 text-white font-semibold py-2 px-5 rounded-md transition">
                PENGGUNA
            </a>

            <!-- Tombol icon -->
            <a href="excel_semua.php" class="bg-teal-400 hover:bg-teal-500 p-3 rounded-md transition inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                </svg>
            </a>

        </div>
    </div>

    <div class="flex gap-4">
        <a href="scan.php"
            class="bg-teal-400 hover:bg-teal-500 text-white font-semibold py-2 px-5 rounded-md transition mr-4">
            CARI DATA
        </a>

        <a href="tambah_data_anak.php"
            class="bg-teal-400 hover:bg-teal-500 text-white font-semibold py-2 px-5 rounded-md transition">
            TAMBAH DATA
        </a>
    </div>

    <!-- Tabel Rekam Medis -->
    <div class="bg-[#E9FAFA] p-6 rounded-2xl shadow-sm">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="text-center border-b border-gray-400">
                    <th class="py-2 px-2 border-r border-gray-400 w-8">No</th>
                    <th class="py-2 px-2 border-r border-gray-400">No Kartu</th>
                    <th class="py-2 px-2 border-r border-gray-400">Nama Ibu</th>
                    <th class="py-2 px-2 border-r border-gray-400">Nama Anak</th>
                    <th class="py-2 px-2 border-r border-gray-400">Umur</th>
                    <th class="py-2 px-2 border-r border-gray-400">Tanggal Terakhir Pemeriksaan</th>
                    <th class="py-2 px-2 border-r border-gray-400">Status Gizi</th>
                    <th class="py-2 px-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="border-b border-gray-300 hover:bg-white/50 text-center">
                    <td class="py-2 px-2 border-r border-gray-300"><?= $no++ ?></td>
                    <td class="py-2 px-2 border-r border-gray-300"><?= htmlspecialchars($row['nokartu']) ?></td>
                    <td class="py-2 px-2 border-r border-gray-300"><?= htmlspecialchars($row['nama_ibu']) ?></td>
                    <td class="py-2 px-2 border-r border-gray-300"><?= htmlspecialchars($row['nama_anak']) ?></td>
                    <td class="py-2 px-2 border-r border-gray-300"><?= $row['umur'] ?> bulan</td>
                    <td class="py-2 px-2 border-r border-gray-300"><?= $row['tanggal_terakhir'] ?? '-' ?></td>
                    <td class="py-2 px-2 border-r border-gray-300"><?= $row['status_gizi'] ?? '-' ?></td>
                    <td class="py-2 px-2 text-center">
                        <a href="detail_anak.php?id_anak=<?= $row['id_anak'] ?>"
                            class="text-blue-500 hover:underline mr-2">Edit</a>
                        <a href="hapus_anak.php?id_anak=<?= $row['id_anak'] ?>"
                            onclick="return confirm('Yakin ingin menghapus data ini?');"
                            class="text-red-500 hover:underline">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr>
                    <td colspan="8" class="py-4 text-center text-gray-500">
                        Belum ada data rekam medis atau hasil pencarian tidak ditemukan.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Tombol Logout -->
    <a href="logout.php"
        class="fixed bottom-6 right-6 bg-red-500 hover:bg-red-600 text-white font-semibold px-5 py-2 rounded-full shadow-lg transition">
        Logout
    </a>

</body>

</html>
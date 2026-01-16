<?php
include 'auth_check.php';
include 'config.php';
include 'functions.php';

// ================== NORMALISASI DATA WHO ==================
function normalizeWHO($data) {
    $fixed = [];
    for ($i = 0; $i <= 60; $i++) {
        $fixed[$i] = $data[$i] ?? null;
    }
    return $fixed;
}

// Validasi ID
$id_anak = isset($_GET['id_anak']) ? (int)$_GET['id_anak'] : 0;
if ($id_anak <= 0) {
    echo "<script>alert('ID anak tidak valid'); window.location='rekammedis.php';</script>";
    exit;
}

// Ambil data anak (AMAN)
$stmt = $conn->prepare("SELECT * FROM data_anak WHERE id_anak = ?");
$stmt->bind_param("i", $id_anak);
$stmt->execute();
$anak = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$anak) {
    echo "<script>alert('Data anak tidak ditemukan'); window.location='rekammedis.php';</script>";
    exit;
}

// Hitung umur DINAMIS (bulan & tahun)
$umur_bulan = hitungUmurBulan($anak['tanggal_lahir']);
$tahun = floor($umur_bulan / 12);
$bulan = $umur_bulan % 12;
$teks_umur = $tahun > 0 ? "$tahun tahun $bulan bulan" : "$bulan bulan";

// Data kunjungan & imunisasi
$queryKunjungan = mysqli_query($conn, "SELECT * FROM data_kunjungan WHERE id_anak='$id_anak' ORDER BY tanggal_kunjungan ASC");
$queryImunisasi = mysqli_query($conn, "SELECT * FROM jadwal_imunisasi WHERE id_anak='$id_anak' ORDER BY tanggal_vaksin DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Anak</title>
    <link href="css/output.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <!-- HEADER -->
    <div class="bg-teal-400 py-5 rounded-t-xl">
        <h2 class="text-2xl font-extrabold text-center text-white">DATA ANAK</h2>
    </div>

    <!-- TAB NAVIGATION -->
    <div class="flex justify-center border-b border-gray-300 mb-6 bg-white">
        <button id="tabKunjunganBtn" class="px-6 py-2 text-gray-600 font-medium tab-active">
            Riwayat Pemeriksaan
        </button>

        <button id="tabImunisasiBtn" class="px-6 py-2 text-gray-600 font-medium">
            Imunisasi
        </button>

        <button id="tabGrafikBtn" class="px-6 py-2 text-gray-600 font-medium">
            Grafik Pertumbuhan
        </button>
    </div>

    <!-- BIODATA -->
    <div class="bg-teal-300 p-6 rounded-xl mb-6 relative">
        <p><b>No Kartu:</b> <?= htmlspecialchars($anak['nokartu']); ?></p>
        <p><b>Nama Ibu:</b> <?= htmlspecialchars($anak['nama_ibu']); ?></p>
        <p><b>Nama Anak:</b> <?= htmlspecialchars($anak['nama_anak']); ?></p>
        <p><b>Jenis Kelamin:</b> <?= htmlspecialchars($anak['jenis_kelamin']); ?></p>
        <p><b>Tanggal Lahir:</b> <?= htmlspecialchars($anak['tanggal_lahir']); ?></p>
        <p><b>Umur Anak:</b> <?= $teks_umur; ?></p>
        <p><b>Alamat:</b> <?= htmlspecialchars($anak['alamat']); ?></p>

        <a href="edit_anak.php?id_anak=<?= $id_anak ?>" class="absolute right-4 bottom-4">✏</a>
    </div>

    <!-- =================== TAB RIWAYAT PEMERIKSAAN =================== -->
    <div id="tabKunjungan" class="block">

        <!-- Ikon Excel hanya muncul di tab kunjungan -->
        <a href="excel_person.php?id_anak=<?= $anak['id_anak'] ?>"
            class="bg-teal-400 hover:bg-teal-500 p-3 rounded-md transition inline-block mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
            </svg>
        </a>

        <a href="tambah_kunjungan.php?id_anak=<?= $anak['id_anak'] ?>"
            class="bg-teal-400 hover:bg-teal-500 text-white font-semibold py-2 px-5 rounded-md mb-4 inline-block">
            TAMBAH DATA KUNJUNGAN
        </a>

        <div class="bg-[#E9FAFA] p-4 rounded-xl">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="border-b border-gray-400 text-center">
                        <th class="py-2 px-2 border-r border-gray-400">Hari/Tanggal</th>
                        <th class="py-2 px-2 border-r border-gray-400">Berat Badan (Kg)</th>
                        <th class="py-2 px-2 border-r border-gray-400">Tinggi Badan (Cm)</th>
                        <th class="py-2 px-2 border-r border-gray-400">Lingkar Kepala (Cm)</th>
                        <th class="py-2 px-2 border-r border-gray-400">Lingkar Lengan (Cm)</th>
                        <th class="py-2 px-2 border-r border-gray-400">Status Gizi</th>
                        <th class="py-2 px-2 border-r border-gray-400">Catatan</th>
                        <th class="py-2 px-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($queryKunjungan) > 0) {
                        while ($k = mysqli_fetch_assoc($queryKunjungan)) { ?>
                    <tr class="border-b border-gray-300 hover:bg-white/50 text-center">
                        <td><?= $k['tanggal_kunjungan'] ?></td>
                        <td><?= $k['berat_badan'] ?> Kg</td>
                        <td><?= $k['tinggi_badan'] ?> cm</td>
                        <td><?= $k['lingkar_kepala'] ?> cm</td>
                        <td><?= $k['lingkar_lengan'] ?> cm</td>
                        <td><?= $k['status_gizi'] ?></td>
                        <td><?= $k['catatan'] ?></td>
                        <td>
                            <a href="edit_kunjungan.php?id_kunjungan=<?= $k['id_kunjungan'] ?>"
                                class="text-blue-500 hover:underline mr-2">Ubah</a>
                            <a href="hapus_kunjungan.php?id_kunjungan=<?= $k['id_kunjungan'] ?>"
                                class="text-red-500 hover:underline"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } 
                    } else {
                        echo "<tr><td colspan='8' class='py-4 text-center text-gray-500'>Belum ada data kunjungan.</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- =================== TAB IMUNISASI =================== -->
    <div id="tabImunisasi" class="hidden">
        <a href="tambah_imunisasi.php?id_anak=<?= $anak['id_anak'] ?>"
            class="bg-teal-400 hover:bg-teal-500 text-white font-semibold py-2 px-5 rounded-md mb-4 inline-block">
            TAMBAH JADWAL IMUNISASI
        </a>

        <div class="bg-[#E9FAFA] p-4 rounded-xl">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="border-b border-gray-400 text-center">
                        <th>No</th>
                        <th>Jenis Vaksin</th>
                        <th>Tanggal Imunisasi</th>
                        <th>Petugas</th>
                        <th>Umur Saat Imunisasi</th>
                        <th>Status</th>
                        <th>keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                $no = 1;
                if (mysqli_num_rows($queryImunisasi) > 0) {
                    while ($i = mysqli_fetch_assoc($queryImunisasi)) { ?>
                    <tr class="border-b border-gray-300 hover:bg-white/50 text-center">
                        <td><?= $no++ ?></td>
                        <td><?= $i['jenis_vaksin'] ?></td>
                        <td><?= $i['tanggal_vaksin'] ?></td>
                        <td><?= $i['petugas'] ?></td>

                        <!-- Umur -->
                        <td>
                            <?php
                        $tglLahir = new DateTime($anak['tanggal_lahir']);
                        $tglVaksin = new DateTime($i['tanggal_vaksin']);
                        $umur = $tglLahir->diff($tglVaksin);
                        echo $umur->y . " thn " . $umur->m . " bln";
                        ?>
                        </td>

                        <td><?= $i['status'] ?></td>

                        <!-- Keterangan -->
                        <td>
                            <?php
$ket = $i['Keterangan'] ?? "-";

// Tentukan warna tulisan berdasarkan isi teks
$warna = "";

if (strpos($ket, "Tepat Waktu") !== false) {
    $warna = "color: black;";
} elseif (strpos($ket, "Terlambat") !== false) {
    $warna = "color: red;";
} elseif (strpos($ket, "Terlalu Dini") !== false) {
    $warna = "color: gray;";
}
?>

                            <span style="<?= $warna; ?>"><?= htmlspecialchars($ket); ?></span>
                        </td>

                        <!-- Aksi -->
                        <td>
                            <a href="edit_imunisasi.php?id_imunisasi=<?= $i['id_imunisasi'] ?>"
                                class="text-blue-500 hover:underline mr-2">Ubah</a>
                            <a href="hapus_imunisasi.php?id_imunisasi=<?= $i['id_imunisasi'] ?>"
                                class="text-red-500 hover:underline"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } 
                } else {
                    echo "<tr><td colspan='8' class='py-4 text-center text-gray-500'>Belum ada data imunisasi.</td></tr>";
                } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- =================== TAB GRAFIK =================== -->
    <div id="tabGrafik" class="hidden bg-[#E8FCFC] p-6 rounded-xl">

        <!-- KETERANGAN WARNA TITIK -->
        <div class="flex justify-center mb-6">
            <img src="img/Keterangan_Grafik.png" style="max-width:50%; height:auto;" class="rounded-lg shadow mx-auto">
        </div>

        <!-- GRAFIK -->
        <div class="grid grid-cols-1 gap-6">
            <div class="border p-4 rounded-xl bg-white shadow">
                <h2 class="text-center font-semibold mb-2">Berat Badan</h2>
                <canvas id="chartBerat"></canvas>
            </div>

            <div class="border p-4 rounded-xl bg-white shadow">
                <h2 class="text-center font-semibold mb-2">Tinggi Badan</h2>
                <canvas id="chartTinggi"></canvas>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <a href="rekammedis.php"
        class="fixed bottom-6 right-6 bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-full shadow-lg transition no-underline">
        ← Kembali
    </a>

    <!-- =================== SCRIPT TAB & GRAFIK =================== -->
    <?php
    // ==================================================
    // // WHO BB/U Z-SCORE 0–24 BULAN
    // // LAKI-LAKI & PEREMPUAN
    // // ==================================================
    // // ---------- LAKI-LAKI ----------
   $boys = [
    '-3' => [
        0=>2.1,1=>2.9,2=>3.8,3=>4.4,4=>4.9,5=>5.3,6=>5.7,7=>5.9,8=>6.2,9=>6.4,
        10=>6.6,11=>6.8,12=>6.9,13=>7.1,14=>7.2,15=>7.4,16=>7.5,17=>7.7,18=>7.8,19=>8.0,
        20=>8.1,21=>8.2,22=>8.4,23=>8.5,24=>8.6,25=>8.8,26=>8.9,27=>9.0,28=>9.1,29=>9.2,
        30=>9.4,31=>9.5,32=>9.6,33=>9.7,34=>9.8,35=>9.9,36=>10.0,37=>10.1,38=>10.2,39=>10.3,
        40=>10.4,41=>10.5,42=>10.6,43=>10.7,44=>10.8,45=>10.9,46=>11.0,47=>11.1,48=>11.2,49=>11.3,
        50=>11.4,51=>11.5,52=>11.6,53=>11.7,54=>11.8,55=>11.9,56=>12.0,57=>12.1,58=>12.2,59=>12.3,
        60=>12.4
    ],
    '-2' => [
        0=>2.5,1=>3.4,2=>4.3,3=>5.0,4=>5.6,5=>6.0,6=>6.4,7=>6.7,8=>6.9,9=>7.1,
        10=>7.4,11=>7.6,12=>7.7,13=>7.9,14=>8.1,15=>8.3,16=>8.4,17=>8.6,18=>8.8,19=>8.9,
        20=>9.1,21=>9.2,22=>9.4,23=>9.5,24=>9.7,25=>9.8,26=>10.0,27=>10.1,28=>10.2,29=>10.4,
        30=>10.5,31=>10.7,32=>10.8,33=>10.9,34=>11.0,35=>11.2,36=>11.3,37=>11.4,38=>11.5,39=>11.6,
        40=>11.8,41=>11.9,42=>12.0,43=>12.1,44=>12.2,45=>12.4,46=>12.5,47=>12.6,48=>12.7,49=>12.8,
        50=>12.9,51=>13.1,52=>13.2,53=>13.3,54=>13.4,55=>13.5,56=>13.6,57=>13.7,58=>13.8,59=>14.0,
        60=>14.1
    ],
    '+2' => [
        0=>4.4,1=>5.8,2=>7.1,3=>8.0,4=>8.7,5=>9.3,6=>9.8,7=>10.3,8=>10.7,9=>11.0,
        10=>11.4,11=>11.7,12=>12.0,13=>12.3,14=>12.6,15=>12.8,16=>13.1,17=>13.4,18=>13.7,19=>13.9,
        20=>14.2,21=>14.5,22=>14.7,23=>15.0,24=>15.3,25=>15.5,26=>15.8,27=>16.1,28=>16.3,29=>16.6,
        30=>16.9,31=>17.1,32=>17.4,33=>17.6,34=>17.8,35=>18.1,36=>18.3,37=>18.6,38=>18.8,39=>19.0,
        40=>19.3,41=>19.5,42=>19.7,43=>20.0,44=>20.2,45=>20.5,46=>20.7,47=>20.9,48=>21.2,49=>21.4,
        50=>21.7,51=>21.9,52=>22.2,53=>22.4,54=>22.7,55=>22.9,56=>23.2,57=>23.4,58=>23.7,59=>23.9,
        60=>24.2
    ],
    '+3' => [
    0=>5.0,1=>6.6,2=>8.0,3=>9.0,4=>9.7,5=>10.4,6=>10.9,7=>11.4,8=>11.8,9=>12.2,
    10=>12.6,11=>12.9,12=>13.2,13=>13.5,14=>13.8,15=>14.1,16=>14.4,17=>14.7,18=>15.0,19=>15.3,
    20=>15.6,21=>15.9,22=>16.2,23=>16.5,24=>16.8,25=>17.1,26=>17.4,27=>17.7,28=>18.0,29=>18.3,
    30=>18.6,31=>18.9,32=>19.2,33=>19.5,34=>19.8,35=>20.1,36=>20.4,37=>20.7,38=>21.0,39=>21.3,
    40=>21.6,41=>21.9,42=>22.2,43=>22.5,44=>22.8,45=>23.1,46=>23.4,47=>23.7,48=>24.0,49=>24.3,
    50=>24.6,51=>24.9,52=>25.2,53=>25.5,54=>25.8,55=>26.1,56=>26.4,57=>26.7,58=>27.0,59=>27.3,
    60=>27.6
]
];
    // ---------- PEREMPUAN ----------
   $girls = [
    '-3' => [
        0=>2.0,1=>2.7,2=>3.4,3=>4.0,4=>4.4,5=>4.8,6=>5.1,7=>5.3,8=>5.6,9=>5.8,
        10=>5.9,11=>6.1,12=>6.3,13=>6.4,14=>6.6,15=>6.7,16=>6.9,17=>7.0,18=>7.2,19=>7.3,
        20=>7.5,21=>7.6,22=>7.8,23=>7.9,24=>8.1,25=>8.2,26=>8.4,27=>8.5,28=>8.6,29=>8.8,
        30=>8.9,31=>9.0,32=>9.1,33=>9.3,34=>9.4,35=>9.5,36=>9.6,37=>9.7,38=>9.8,39=>9.9,
        40=>10.1,41=>10.2,42=>10.3,43=>10.4,44=>10.5,45=>10.6,46=>10.7,47=>10.8,48=>10.9,49=>11.0,
        50=>11.1,51=>11.2,52=>11.3,53=>11.4,54=>11.5,55=>11.6,56=>11.7,57=>11.8,58=>11.9,59=>12.0,
        60=>12.1
    ],
    '-2' => [
        0=>2.4,1=>3.2,2=>3.9,3=>4.5,4=>5.0,5=>5.4,6=>5.7,7=>6.0,8=>6.3,9=>6.5,
        10=>6.7,11=>6.9,12=>7.0,13=>7.2,14=>7.4,15=>7.6,16=>7.7,17=>7.9,18=>8.1,19=>8.2,
        20=>8.4,21=>8.6,22=>8.7,23=>8.9,24=>9.0,25=>9.2,26=>9.4,27=>9.5,28=>9.7,29=>9.8,
        30=>10.0,31=>10.1,32=>10.3,33=>10.4,34=>10.5,35=>10.7,36=>10.8,37=>10.9,38=>11.1,39=>11.2,
        40=>11.3,41=>11.5,42=>11.6,43=>11.7,44=>11.8,45=>12.0,46=>12.1,47=>12.2,48=>12.3,49=>12.4,
        50=>12.6,51=>12.7,52=>12.8,53=>12.9,54=>13.0,55=>13.2,56=>13.3,57=>13.4,58=>13.5,59=>13.6,
        60=>13.7
    ],
    '+2' => [
        0=>4.2,1=>5.5,2=>6.6,3=>7.5,4=>8.2,5=>8.8,6=>9.3,7=>9.8,8=>10.2,9=>10.5,
        10=>10.9,11=>11.2,12=>11.5,13=>11.8,14=>12.1,15=>12.4,16=>12.6,17=>12.9,18=>13.2,19=>13.5,
        20=>13.7,21=>14.0,22=>14.3,23=>14.6,24=>14.8,25=>15.1,26=>15.4,27=>15.7,28=>16.0,29=>16.2,
        30=>16.5,31=>16.8,32=>17.1,33=>17.3,34=>17.6,35=>17.9,36=>18.1,37=>18.4,38=>18.7,39=>19.0,
        40=>19.2,41=>19.5,42=>19.8,43=>20.1,44=>20.4,45=>20.7,46=>20.9,47=>21.2,48=>21.5,49=>21.8,
        50=>22.1,51=>22.4,52=>22.6,53=>22.9,54=>23.2,55=>23.5,56=>23.8,57=>24.1,58=>24.4,59=>24.6,
        60=>24.9
    ],
    '+3' => [
    0=>4.8, 1=>6.2, 2=>7.5, 3=>8.5, 4=>9.3, 5=>10.0,
    6=>10.6, 7=>11.1, 8=>11.6, 9=>12.0, 10=>12.4, 11=>12.8,
    12=>13.1, 13=>13.5, 14=>13.8, 15=>14.1, 16=>14.5, 17=>14.8,
    18=>15.1, 19=>15.4, 20=>15.7, 21=>16.0, 22=>16.4, 23=>16.7,
    24=>17.0, 25=>17.3, 26=>17.7, 27=>18.0, 28=>18.3, 29=>18.6,
    30=>18.9, 31=>19.2, 32=>19.5, 33=>19.8, 34=>20.1, 35=>20.4,
    36=>20.7, 37=>21.0, 38=>21.3, 39=>21.6, 40=>21.9, 41=>22.1,
    42=>22.4, 43=>22.7, 44=>23.0, 45=>23.3, 46=>23.6, 47=>23.9,
    48=>24.2, 49=>24.5, 50=>24.8, 51=>25.1, 52=>25.4, 53=>25.7,
    54=>26.0, 55=>26.3, 56=>26.6, 57=>26.9, 58=>27.2, 59=>27.5,
    60=>27.8
]
];
    $who_tb = [
    'L' => [
    '-3' => [
        0=>44.2,1=>48.9,2=>52.4,3=>55.3,4=>57.6,5=>59.6,6=>61.2,7=>62.7,8=>64.0,9=>65.2,
        10=>66.4,11=>67.6,12=>68.6,13=>69.6,14=>70.6,15=>71.6,16=>72.5,17=>73.3,18=>74.2,19=>75.0,
        20=>75.8,21=>76.5,22=>77.2,23=>78.0,24=>78.0,25=>78.6,26=>79.3,27=>79.9,28=>80.5,29=>81.1,
        30=>81.7,31=>82.3,32=>82.8,33=>83.4,34=>83.9,35=>84.4,36=>85.0,37=>85.5,38=>86.0,39=>86.5,
        40=>87.0,41=>87.5,42=>88.0,43=>88.4,44=>88.9,45=>89.4,46=>89.8,47=>90.3,48=>90.7,49=>91.2,
        50=>91.6,51=>92.1,52=>92.5,53=>93.0,54=>93.4,55=>93.9,56=>94.3,57=>94.7,58=>95.2,59=>95.6,
        60=>96.1
    ],
    '-2' => [
        0=>46.1,1=>50.8,2=>54.4,3=>57.3,4=>59.7,5=>61.7,6=>63.3,7=>64.8,8=>66.2,9=>67.5,
        10=>68.7,11=>69.9,12=>71.0,13=>72.1,14=>73.1,15=>74.1,16=>75.0,17=>76.0,18=>76.9,19=>77.7,
        20=>78.6,21=>79.4,22=>80.2,23=>81.0,24=>81.0,25=>81.7,26=>82.5,27=>83.1,28=>83.8,29=>84.5,
        30=>85.1,31=>85.7,32=>86.4,33=>86.9,34=>87.5,35=>88.1,36=>88.7,37=>89.2,38=>89.8,39=>90.3,
        40=>90.9,41=>91.4,42=>91.9,43=>92.4,44=>93.0,45=>93.5,46=>94.0,47=>94.4,48=>94.9,49=>95.4,
        50=>95.9,51=>96.4,52=>96.9,53=>97.4,54=>97.8,55=>98.3,56=>98.8,57=>99.3,58=>99.7,59=>100.2,
        60=>100.7
    ],
    '+2' => [
        0=>53.7,1=>58.6,2=>62.4,3=>65.5,4=>68.0,5=>70.1,6=>71.9,7=>73.5,8=>75.0,9=>76.5,
        10=>77.9,11=>79.2,12=>80.5,13=>81.8,14=>83.0,15=>84.2,16=>85.4,17=>86.5,18=>87.7,19=>88.8,
        20=>89.8,21=>90.9,22=>91.9,23=>92.9,24=>93.2,25=>94.2,26=>95.2,27=>96.1,28=>97.0,29=>97.9,
        30=>98.7,31=>99.6,32=>100.4,33=>101.2,34=>102.0,35=>102.7,36=>103.5,37=>104.2,38=>105.0,39=>105.7,
        40=>106.4,41=>107.1,42=>107.8,43=>108.5,44=>109.1,45=>109.8,46=>110.4,47=>111.1,48=>111.7,49=>112.4,
        50=>113.0,51=>113.6,52=>114.2,53=>114.9,54=>115.5,55=>116.1,56=>116.7,57=>117.4,58=>118.0,59=>118.6,
        60=>119.2
    ],
    '+3' => [
    0=>55.6, 1=>60.6, 2=>64.4, 3=>67.6, 4=>70.1, 5=>72.2,
    6=>74.0, 7=>75.7, 8=>77.2, 9=>78.7, 10=>80.1, 11=>81.5,
    12=>82.9, 13=>84.2, 14=>85.5, 15=>86.7, 16=>88.0, 17=>89.2,
    18=>90.4, 19=>91.5, 20=>92.6, 21=>93.8, 22=>94.9, 23=>95.9,
    24=>96.2, 25=>97.3, 26=>98.3, 27=>99.3, 28=>100.3, 29=>101.2,
    30=>102.1, 31=>103.0, 32=>103.9, 33=>104.8, 34=>105.6, 35=>106.4,
    36=>107.2, 37=>108.0, 38=>108.8, 39=>109.5, 40=>110.3, 41=>111.0,
    42=>111.7, 43=>112.5, 44=>113.2, 45=>113.9, 46=>114.6, 47=>115.3,
    48=>116.0, 49=>116.7, 50=>117.4, 51=>118.1, 52=>118.8, 53=>119.5,
    54=>120.1, 55=>120.8, 56=>121.5, 57=>122.1, 58=>122.8, 59=>123.4,
    60=>124.1
]
],
    'P' => [
    '-3' => [
        0=>43.6, 1=>47.8, 2=>51.0, 3=>53.5, 4=>55.6, 5=>57.4,
        6=>58.9, 7=>60.3, 8=>61.7, 9=>62.9, 10=>64.1, 11=>65.2,
        12=>66.3, 13=>67.3, 14=>68.3, 15=>69.3, 16=>70.2, 17=>71.1,
        18=>72.0, 19=>72.8, 20=>73.7, 21=>74.5, 22=>75.2, 23=>76.0,
        24=>76.0, 25=>76.8, 26=>77.5, 27=>78.1, 28=>78.8, 29=>79.5,
        30=>80.1, 31=>80.7, 32=>81.3, 33=>81.9, 34=>82.5, 35=>83.1,
        36=>83.6, 37=>84.2, 38=>84.7, 39=>85.3, 40=>85.8, 41=>86.3,
        42=>86.8, 43=>87.4, 44=>87.9, 45=>88.4, 46=>88.9, 47=>89.3,
        48=>89.8, 50=>90.7, 51=>91.2, 52=>91.7, 53=>92.1, 54=>92.6,
        55=>93.0, 56=>93.4, 57=>93.9, 58=>94.3, 59=>94.7,60=>95.2
    ],
    '-2' => [
        0=>45.4, 1=>49.8, 2=>53.0, 3=>55.6, 4=>57.8, 5=>59.6,
        6=>61.2, 7=>62.7, 8=>64.0, 9=>65.3, 10=>66.5, 11=>67.7,
        12=>68.9, 13=>70.0, 14=>71.0, 15=>72.0, 16=>73.0, 17=>74.0,
        18=>74.9, 19=>75.8, 20=>76.7, 21=>77.5, 22=>78.4, 23=>79.2,
        24=>79.3, 25=>80.0, 26=>80.8, 27=>81.5, 28=>82.2, 29=>82.9,
        30=>83.6, 31=>84.3, 32=>84.9, 33=>85.6, 34=>86.2, 35=>86.8,
        36=>87.4, 37=>88.0, 38=>88.6, 39=>89.2, 40=>89.8, 41=>90.4,
        42=>90.9, 43=>91.5, 44=>92.0, 45=>92.5, 46=>93.1, 47=>93.6,
        48=>94.1, 50=>95.1, 51=>95.6, 52=>96.1, 53=>96.6, 54=>97.1,
        55=>97.6, 56=>98.1, 57=>98.5, 58=>99.0, 59=>99.5, 60=>99.9
    ],
    '+2' => [
        0=>52.9, 1=>57.6, 2=>61.1, 3=>64.0, 4=>66.4, 5=>68.5,
        6=>70.3, 7=>71.9, 8=>73.5, 9=>75.0, 10=>76.4, 11=>77.8,
        12=>79.2, 13=>80.5, 14=>81.7, 15=>83.0, 16=>84.2, 17=>85.4,
        18=>86.5, 19=>87.6, 20=>88.7, 21=>89.8, 22=>90.8, 23=>91.9,
        24=>92.2, 25=>93.1, 26=>94.1, 27=>95.0, 28=>96.0, 29=>96.9,
        30=>97.7, 31=>98.6, 32=>99.4, 33=>100.3, 34=>101.1, 35=>101.9,
        36=>102.7, 37=>103.4, 38=>104.2, 39=>105.0, 40=>105.7, 41=>106.4,
        42=>107.2, 43=>107.9, 44=>108.6, 45=>109.3, 46=>110.0, 47=>110.7,
        48=>111.3, 50=>112.7, 51=>113.3, 52=>114.0, 53=>114.6, 54=>115.2,
        55=>115.9, 56=>116.5, 57=>117.1, 58=>117.7, 59=>118.3, 60=>118.9
    ],
    '+3' => [
        0=>54.7, 1=>59.5, 2=>63.2, 3=>66.1, 4=>68.6, 5=>70.7,
        6=>72.5, 7=>74.1, 8=>75.7, 9=>77.2, 10=>78.6, 11=>80.0,
        12=>81.4, 13=>82.7, 14=>84.0, 15=>85.3, 16=>86.6, 17=>87.8,
        18=>89.0, 19=>90.2, 20=>91.4, 21=>92.5, 22=>93.7, 23=>94.9,
        24=>95.2, 25=>96.3, 26=>97.3, 27=>98.3, 28=>99.3, 29=>100.3,
        30=>101.2, 31=>102.1, 32=>103.0, 33=>103.9, 34=>104.8, 35=>105.6,
        36=>106.4, 37=>107.2, 38=>108.0, 39=>108.8, 40=>109.5, 41=>110.3,
        42=>111.0, 43=>111.8, 44=>112.5, 45=>113.3, 46=>114.0, 47=>114.7,
        48=>115.4, 49=>116.1, 50=>116.8, 51=>117.5, 52=>118.1, 53=>118.8,
        54=>119.5, 55=>120.1, 56=>120.8, 57=>121.4, 58=>122.1, 59=>122.7,
        60=>123.3
        ]
        ],
                ];

                // ================== PERBAIKI INDEX WHO TB/U ==================
                foreach ($who_tb as $jk => $zscore) {
                    foreach ($zscore as $key => $values) {
                        $who_tb[$jk][$key] = normalizeWHO($values);
                        }
                        }

                $jkKey = ($anak['jenis_kelamin'] === 'L') ? 'L' : 'P';
    ?>

    <?php
// ================== WHO BB/U ==================
$who_bb = [
   'L' => $boys,
   'P' => $girls
];

// ================== NORMALISASI WHO BB/U ==================
foreach ($who_bb as $jk => $zscore) {
    foreach ($zscore as $key => $values) {
        $who_bb[$jk][$key] = normalizeWHO($values);
    }
}

// ================== DATA KUNJUNGAN ==================
$dataKunjungan = [];
mysqli_data_seek($queryKunjungan, 0);

while ($row = mysqli_fetch_assoc($queryKunjungan)) {
    $umur = hitungUmurBulan($anak['tanggal_lahir'], $row['tanggal_kunjungan']);
    if ($umur <= 60) {
        $row['umur_bulan'] = $umur;
        $dataKunjungan[] = $row;
    }
}

usort($dataKunjungan, fn($a, $b) => $a['umur_bulan'] <=> $b['umur_bulan']);

$jkKey = ($anak['jenis_kelamin'] === 'L') ? 'L' : 'P';
?>

    <!-- =================== SCRIPT TAB & GRAFIK =================== -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnKunjungan = document.getElementById('tabKunjunganBtn');
        const btnImunisasi = document.getElementById('tabImunisasiBtn');
        const btnGrafik = document.getElementById('tabGrafikBtn');

        const tabKunjungan = document.getElementById('tabKunjungan');
        const tabImunisasi = document.getElementById('tabImunisasi');
        const tabGrafik = document.getElementById('tabGrafik');

        function hideAllTabs() {
            tabKunjungan.classList.add('hidden');
            tabImunisasi.classList.add('hidden');
            tabGrafik.classList.add('hidden');

            btnKunjungan.classList.remove('tab-active');
            btnImunisasi.classList.remove('tab-active');
            btnGrafik.classList.remove('tab-active');
        }

        btnKunjungan.addEventListener('click', () => {
            hideAllTabs();
            tabKunjungan.classList.remove('hidden');
            btnKunjungan.classList.add('tab-active');
        });

        btnImunisasi.addEventListener('click', () => {
            hideAllTabs();
            tabImunisasi.classList.remove('hidden');
            btnImunisasi.classList.add('tab-active');
        });

        // Perbaikan: Pindahkan pembuatan grafik ke sini agar hanya dibuat saat tab diklik
        btnGrafik.addEventListener('click', () => {
            hideAllTabs();
            tabGrafik.classList.remove('hidden');
            btnGrafik.classList.add('tab-active');

            // Cek jika grafik sudah dibuat (untuk menghindari duplikasi)
            if (document.getElementById('chartBerat').chart || document.getElementById('chartTinggi')
                .chart) return;

            // Ambil elemen canvas
            const chartBerat = document.getElementById('chartBerat');
            const chartTinggi = document.getElementById('chartTinggi');
            if (!chartBerat || !chartTinggi) {
                console.error('Canvas tidak ditemukan!');
                return;
            }

            // Data dari PHP
            const dataKunjungan = <?= json_encode($dataKunjungan); ?>;
            const whoBB = <?= json_encode($who_bb[$jkKey]); ?>;
            const whoTB = <?= json_encode($who_tb[$jkKey]); ?>;

            console.log('Data Kunjungan:', dataKunjungan); // Debug: Cek data
            console.log('WHO BB:', whoBB); // Debug: Cek data WHO

            if (dataKunjungan.length === 0) {
                alert('Tidak ada data kunjungan untuk grafik.');
                return;
            }

            // Labels lengkap 0-bulan kunjungan
            const labels = dataKunjungan.map(d => d.umur_bulan);

            // Data anak sebagai sparse array (null kecuali pada bulan kunjungan)
            const beratAnak = dataKunjungan.map(d => +d.berat_badan);
            const tinggiAnak = dataKunjungan.map(d => +d.tinggi_badan);
            const statusAnak = dataKunjungan.map(d => d.status_gizi ?? '');
            dataKunjungan.forEach(d => {
                const idx = d.umur_bulan;
                if (idx <= 60) {
                    beratAnak[idx] = +d.berat_badan;
                    tinggiAnak[idx] = +d.tinggi_badan;
                    statusAnak[idx] = d.status_gizi;
                }
            });

            // Fungsi warna titik berdasarkan status
            const warnaStatus = s => {
                s = (s || '').toLowerCase().trim();

                if (s.includes('buruk')) return '#000000';
                if (s.includes('kurang')) return '#FFD600';
                if (s.includes('baik') || s.includes('normal')) return '#00C853';
                if (s.includes('lebih')) return '#FF9800';
                if (s.includes('obes')) return '#F44336';

                // fallback JANGAN biru
                return '#9E9E9E'; // abu-abu
            };

            // Data WHO lengkap untuk BB
            const bbHitam = labels.map(u => whoBB['-3'][u] ?? null);
            const bbKuning = labels.map(u => whoBB['-2'][u] ?? null);
            const bbHijau = labels.map(u => whoBB['+2'][u] ?? null);
            const bbOranye = labels.map(u => whoBB['+3'][u] ?? null);

            // Grafik Berat Badan
            new Chart(chartBerat, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Gizi Buruk',
                            data: bbHitam,
                            fill: true,
                            backgroundColor: 'rgba(0,0,0,.35)',
                            borderWidth: 0
                        },
                        {
                            label: 'Gizi Kurang',
                            data: bbKuning,
                            fill: '-1',
                            backgroundColor: 'rgba(255,215,0,.35)',
                            borderWidth: 0
                        },
                        {
                            label: 'Gizi Baik',
                            data: bbHijau,
                            fill: '-1',
                            backgroundColor: 'rgba(0,200,83,.30)',
                            borderWidth: 0
                        },
                        {
                            label: 'Gizi Lebih',
                            data: bbOranye,
                            fill: '-1',
                            backgroundColor: 'rgba(255,152,0,.30)',
                            borderWidth: 0
                        },
                        {
                            label: 'Obesitas',
                            fill: '-1',
                            backgroundColor: 'rgb(255, 255, 255)',
                            borderWidth: 3
                        },
                        {
                            label: 'BB Anak',
                            data: beratAnak,
                            borderColor: '#00BCD4',
                            backgroundColor: '#00BCD4',
                            fill: false,
                            tension: 0.3,
                            pointBackgroundColor: statusAnak.map(warnaStatus),
                            pointRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Umur (Bulan)'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Berat Badan (Kg)'
                            }
                        }
                    }
                }
            });

            // Data WHO lengkap untuk TB
            const tbHitam = labels.map(u => whoTB['-3'][u] ?? null);
            const tbKuning = labels.map(u => whoTB['-2'][u] ?? null);
            const tbHijau = labels.map(u => whoTB['+2'][u] ?? null);
            const tbOranye = labels.map(u => whoTB['+3'][u] ?? null);

            // ================== WARNA TITIK BERDASARKAN ZONA TB/U WHO ==================
            const warnaTitikTB = (tb, umur) => {
                if (tb == null || umur == null) return '#9E9E9E';

                const min3 = whoTB['-3'][umur];
                const min2 = whoTB['-2'][umur];

                if (min3 == null || min2 == null) return '#9E9E9E';

                if (tb < min3) return '#000000'; // sangat pendek
                if (tb < min2) return '#FFD600'; // pendek
                return '#00C853'; // normal / tinggi
            };

            // Grafik Tinggi Badan
            new Chart(chartTinggi, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Sangat Pendek',
                            data: tbHitam,
                            fill: true,
                            backgroundColor: 'rgba(0,0,0,.35)',
                            borderWidth: 0
                        },
                        {
                            label: 'Pendek',
                            data: tbKuning,
                            fill: '-1',
                            backgroundColor: 'rgba(255,215,0,.35)',
                            borderWidth: 0
                        },
                        {
                            label: 'Tinggi',
                            data: tbHijau,
                            fill: '-1',
                            backgroundColor: 'rgba(0,200,83,.30)',
                            borderWidth: 0
                        },
                        {
                            label: 'Sangat Tinggi',
                            fill: '-1',
                            backgroundColor: 'rgb(255, 255, 255)',
                            borderWidth: 3
                        },
                        {
                            label: 'TB Anak',
                            data: tinggiAnak,
                            borderColor: '#3F51B5',
                            pointBackgroundColor: dataKunjungan.map(d =>
                                warnaTitikTB(+d.tinggi_badan, d.umur_bulan)
                            ),
                            pointRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Umur (Bulan)'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Tinggi Badan (Cm)'
                            }
                        }
                    }
                }
            });
        });
    });
    </script>


</body>

</html>
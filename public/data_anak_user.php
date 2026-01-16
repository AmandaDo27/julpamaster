<?php
include 'auth_user.php';   // proteksi user login
include 'config.php';

// Ambil nokartu DARI SESSION (BUKAN URL)
$nokartu = $_SESSION['nokartu'];

// Ambil data anak
$queryAnak = mysqli_query(
    $conn,
    "SELECT * FROM data_anak WHERE nokartu='$nokartu'"
);

$anak = mysqli_fetch_assoc($queryAnak);

// Jika data tidak ditemukan (aman)
if (!$anak) {
    echo "<script>
        alert('Data anak tidak ditemukan');
        window.location='logout_user.php';
    </script>";
    exit;
}

// Ambil id anak
$id_anak = $anak['id_anak'];

// Ambil data kunjungan & imunisasi
$queryKunjungan = mysqli_query($conn, "SELECT * FROM data_kunjungan WHERE id_anak='$id_anak' ORDER BY tanggal_kunjungan ASC");
$queryImunisasi = mysqli_query($conn, "SELECT * FROM jadwal_imunisasi WHERE id_anak='$id_anak' ORDER BY tanggal_vaksin DESC");

// ===================== DATA UNTUK GRAFIK =====================
$umur_bulan = [];
$berat = [];
$tinggi = [];
$status_gizi = [];

$tglLahir = new DateTime($anak['tanggal_lahir']);

mysqli_data_seek($queryKunjungan, 0);
while ($row = mysqli_fetch_assoc($queryKunjungan)) {

    // Hitung umur dalam bulan
    $tglKunjungan = new DateTime($row['tanggal_kunjungan']);
    $diff = $tglLahir->diff($tglKunjungan);
    $umur_bulan[] = ($diff->y * 12) + $diff->m;

    // Ambil berat & tinggi
    $berat[] = $row['berat_badan'];
    $tinggi[] = $row['tinggi_badan'];
    $status_gizi[] = $row['status_gizi'];
}

// Reset pointer lagi untuk tabel
mysqli_data_seek($queryKunjungan, 0);

?>

<?php
// =======================
// WHO BB/U (0–24 bulan)
// =======================

$who = [
  'L' => [
    '-3' => [0=>2.1,1=>2.9,2=>3.8,3=>4.4,4=>4.9,5=>5.3,6=>5.7,7=>5.9,8=>6.2,9=>6.4,10=>6.6,11=>6.8,12=>6.9,13=>7.1,14=>7.2,15=>7.4,16=>7.5,17=>7.7,18=>7.8,19=>8.0,20=>8.1,21=>8.2,22=>8.4,23=>8.5,24=>8.6],
    '-2' => [0=>2.5,1=>3.4,2=>4.3,3=>5.0,4=>5.6,5=>6.0,6=>6.4,7=>6.7,8=>6.9,9=>7.1,10=>7.4,11=>7.6,12=>7.7,13=>7.9,14=>8.1,15=>8.3,16=>8.4,17=>8.6,18=>8.8,19=>8.9,20=>9.1,21=>9.2,22=>9.4,23=>9.5,24=>9.7],
    '+2' => [0=>4.4,1=>5.8,2=>7.1,3=>8.0,4=>8.7,5=>9.3,6=>9.8,7=>10.3,8=>10.7,9=>11.0,10=>11.4,11=>11.7,12=>12.0,13=>12.3,14=>12.6,15=>12.8,16=>13.1,17=>13.4,18=>13.7,19=>13.9,20=>14.2,21=>14.5,22=>14.7,23=>15.0,24=>15.3],
  ],
  'P' => [
    '-3' => [0=>2.0,1=>2.7,2=>3.4,3=>4.0,4=>4.4,5=>4.8,6=>5.1,7=>5.3,8=>5.6,9=>5.8,10=>5.9,11=>6.1,12=>6.3,13=>6.4,14=>6.6,15=>6.7,16=>6.9,17=>7.0,18=>7.2,19=>7.3,20=>7.5,21=>7.6,22=>7.8,23=>7.9,24=>8.1],
    '-2' => [0=>2.4,1=>3.2,2=>3.9,3=>4.5,4=>5.0,5=>5.4,6=>5.7,7=>6.0,8=>6.3,9=>6.5,10=>6.7,11=>6.9,12=>7.0,13=>7.2,14=>7.4,15=>7.6,16=>7.7,17=>7.9,18=>8.1,19=>8.2,20=>8.4,21=>8.6,22=>8.7,23=>8.9,24=>9.0],
    '+2' => [0=>4.2,1=>5.5,2=>6.6,3=>7.5,4=>8.2,5=>8.8,6=>9.3,7=>9.8,8=>10.2,9=>10.5,10=>10.9,11=>11.2,12=>11.5,13=>11.8,14=>12.1,15=>12.4,16=>12.6,17=>12.9,18=>13.2,19=>13.5,20=>13.7,21=>14.0,22=>14.3,23=>14.6,24=>14.8],
  ]
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Anak</title>
    <link href="css/output.css" rel="stylesheet" />

    <style>
    .tab-active {
        border-bottom: 2px solid #3b82f6;
        color: #3b82f6;
    }

    .card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .logout-btn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #ff2d2d;
        color: #ffffff;
        padding: 12px 28px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        box-shadow: 0 6px 15px rgba(255, 45, 45, 0.4);
        transition: all 0.25s ease;
        z-index: 999;
    }

    .logout-btn:hover {
        background-color: #e60000;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255, 45, 45, 0.5);
    }
    </style>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <!-- HEADER -->
    <div class="bg-teal-400 py-5 rounded-t-xl">
        <h2 class="text-2xl font-extrabold text-center text-white tracking-wide">DATA ANAK</h2>
    </div>

    <!-- Tab Navigation -->
    <div class="flex justify-center border-b border-gray-300 mb-6 bg-white">
        <button id="tabKunjunganBtn" class="px-6 py-2 text-gray-600 font-medium tab-active">Riwayat Pemeriksaan</button>
        <button id="tabImunisasiBtn" class="px-6 py-2 text-gray-600 font-medium">Imunisasi</button>
        <button id="tabGrafikBtn" class="px-6 py-2 text-gray-600 font-medium">Grafik</button>
        <button id="tabInformasiBtn" class="px-6 py-2 text-gray-600 font-medium">Informasi</button>

    </div>

    <!-- Biodata Anak -->
    <div class="bg-teal-300 p-6 rounded-xl mb-6 relative">
        <div>
            <p><b>No Kartu:</b> <?= $anak['nokartu'] ?></p>
            <p><b>Nama Anak:</b> <?= $anak['nama_anak'] ?></p>
            <p><b>Jenis Kelamin:</b> <?= $anak['jenis_kelamin'] ?></p>
            <p><b>Tanggal Lahir:</b> <?= $anak['tanggal_lahir'] ?></p>
            <p><b>Alamat:</b> <?= $anak['alamat'] ?></p>
            <p><b>Nama Ibu:</b> <?= $anak['nama_ibu'] ?></p>
        </div>
    </div>

    <!-- =================== TAB RIWAYAT PEMERIKSAAN =================== -->
    <div id="tabKunjungan" class="block">
        <div class="bg-[#E9FAFA] p-4 rounded-xl">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="border-b border-gray-400 text-center">
                        <th class="py-2 px-2 border-r border-gray-400">Hari/Tanggal</th>
                        <th class="py-2 px-2 border-r border-gray-400">Berat Badan</th>
                        <th class="py-2 px-2 border-r border-gray-400">Tinggi Badan</th>
                        <th class="py-2 px-2 border-r border-gray-400">Lingkar Kepala</th>
                        <th class="py-2 px-2 border-r border-gray-400">Lingkar Lengan</th>
                        <th class="py-2 px-2 border-r border-gray-400">Status Gizi</th>
                        <th class="py-2 px-2 border-r border-gray-400">Catatan</th>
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
                    </tr>
                    <?php } 
                    } else {
                        echo "<tr><td colspan='7' class='py-4 text-center text-gray-500'>Belum ada data kunjungan.</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- =================== TAB IMUNISASI =================== -->
    <div id="tabImunisasi" class="hidden">
        <div class="bg-[#E9FAFA] p-4 rounded-xl">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="border-b border-gray-400 text-center">
                        <th class="py-2 px-2 border-r border-gray-400 w-10">No</th>
                        <th class="py-2 px-2 border-r border-gray-400">Jenis Vaksin</th>
                        <th class="py-2 px-2 border-r border-gray-400">Tanggal Imunisasi</th>
                        <th class="py-2 px-2 border-r border-gray-400">Petugas</th>
                        <th class="py-2 px-2 border-r border-gray-400">Umur</th>
                        <th class="py-2 px-2 border-r border-gray-400">Status</th>
                        <th class="py-2 px-2 border-r border-gray-400">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                $no = 1;

                if (mysqli_num_rows($queryImunisasi) > 0) {
                    while ($i = mysqli_fetch_assoc($queryImunisasi)) {

                        // Hitung umur saat imunisasi
                        $tglLahir = new DateTime($anak['tanggal_lahir']);
                        $tglVaksin = new DateTime($i['tanggal_vaksin']);
                        $umur = $tglLahir->diff($tglVaksin);

                        // Ambil keterangan dari database
                        $keterangan = !empty($i['Keterangan']) ? $i['Keterangan'] : "-";
                ?>
                    <tr class="border-b border-gray-300 hover:bg-white/50 text-center">
                        <td><?= $no++ ?></td>
                        <td><?= $i['jenis_vaksin'] ?></td>
                        <td><?= $i['tanggal_vaksin'] ?></td>
                        <td><?= $i['petugas'] ?></td>

                        <td><?= $umur->y . " thn " . $umur->m . " bln" ?></td>

                        <td><?= $i['status'] ?></td>

                        <td><?= $keterangan ?></td>
                    </tr>
                    <?php 
                    } 
                } else {
                    echo "<tr><td colspan='7' class='py-4 text-center text-gray-500'>Belum ada data imunisasi.</td></tr>";
                } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- =================== TAB GRAFIK =================== -->
    <div id="tabGrafik" class="hidden bg-[#E8FCFC] p-6 rounded-xl">
        <div class="grid grid-cols-1 gap-6">

            <!-- KETERANGAN WARNA TITIK -->
            <div class="flex justify-center mb-6">
                <img src="img/keterangan_grafik.jpg" style="max-width:50%; height:auto;"
                    class="rounded-lg shadow mx-auto">
            </div>

            <!-- Grafik Berat -->
            <div class="border p-4 rounded-xl bg-white shadow h-64">
                <h2 class="text-center font-semibold mb-2">Berat Badan</h2>
                <div class="h-52">
                    <canvas id="grafikBerat"></canvas>
                </div>
            </div>

            <!-- Grafik Tinggi -->
            <div class="border p-4 rounded-xl bg-white shadow h-64">
                <h2 class="text-center font-semibold mb-2">Tinggi Badan</h2>
                <div class="h-52">
                    <canvas id="grafikTinggi"></canvas>
                </div>
            </div>

        </div>
    </div>

    <!-- =================== TAB INFORMASI =================== -->
    <div id="tabInformasi" class="hidden max-w-2xl mx-auto">

        <!-- Poster Imunisasi -->
        <div class="card p-4 mb-8">
            <h3 class="text-center font-semibold text-xl text-gray-700 mb-4 italic">
                Informasi Imunisasi
            </h3>

            <img src="img/poster_1.jpg" style="max-width:50%; height:auto;" class="rounded-lg shadow mx-auto">
            <img src="img/poster_2.jpg" style="max-width:50%; height:auto;" class="rounded-lg shadow mx-auto">
            <img src="img/poster_3.jpg" style="max-width:50%; height:auto;" class="rounded-lg shadow mx-auto">
        </div>

        <!-- Poster Status Gizi -->
        <div class="card p-4 mb-8">
            <h3 class="text-center font-semibold text-xl text-gray-700 mb-4 italic">
                Status Gizi
            </h3>
            <img src="img/poster_2.jpg" style="max-width:50%; height:auto;" class="rounded-lg shadow mx-auto">
        </div>

    </div>

    <!-- Script TAB -->
    <script>
    const tabKunjunganBtn = document.getElementById('tabKunjunganBtn');
    const tabImunisasiBtn = document.getElementById('tabImunisasiBtn');
    const tabGrafikBtn = document.getElementById('tabGrafikBtn');
    const tabInformasiBtn = document.getElementById('tabInformasiBtn');

    const tabKunjungan = document.getElementById('tabKunjungan');
    const tabImunisasi = document.getElementById('tabImunisasi');
    const tabGrafik = document.getElementById('tabGrafik');
    const tabInformasi = document.getElementById('tabInformasi');

    function setActiveTab(btn, tab) {
        [tabKunjunganBtn, tabImunisasiBtn, tabGrafikBtn, tabInformasiBtn].forEach(b => b.classList.remove(
            'tab-active'));
        btn.classList.add('tab-active');

        [tabKunjungan, tabImunisasi, tabGrafik, tabInformasi].forEach(t => t.classList.add('hidden'));
        tab.classList.remove('hidden');
    }

    tabKunjunganBtn.onclick = () => setActiveTab(tabKunjunganBtn, tabKunjungan);
    tabImunisasiBtn.onclick = () => setActiveTab(tabImunisasiBtn, tabImunisasi);
    tabGrafikBtn.onclick = () => setActiveTab(tabGrafikBtn, tabGrafik);
    tabInformasiBtn.onclick = () => setActiveTab(tabInformasiBtn, tabInformasi);
    </script>

    <!-- DATA PHP KE JAVASCRIPT -->
    <script>
    const umur_bulan = <?= json_encode($umur_bulan) ?>;
    const berat = <?= json_encode($berat) ?>;
    const tinggi = <?= json_encode($tinggi) ?>;
    const status_gizi = <?= json_encode($status_gizi) ?>;
    <?php
    $jk = strtolower($anak['jenis_kelamin']);
    $jkKey = ($jk == 'laki-laki' || $jk == 'l') ? 'L' : 'P';
    ?>
    const who = <?= json_encode($who[$jkKey]) ?>;
    </script>

    <!-- Grafik Chart.js -->
    <script>
    function warnaStatusGizi(status) {
        switch (status.toLowerCase()) {
            case 'gizi buruk':
                return 'black';
            case 'gizi kurang':
                return 'yellow';
            case 'gizi baik':
                return 'green';
            case 'gizi lebih':
                return 'orange';
            case 'obesitas':
                return 'red';
            default:
                return 'gray';
        }
    }

    const warnaTitik = status_gizi.map(s => warnaStatusGizi(s));
    const zonaHitam = umur_bulan.map(u => who['-3'][u] ?? null);
    const zonaKuning = umur_bulan.map(u => who['-2'][u] ?? null);
    const zonaHijau = umur_bulan.map(u => who['+2'][u] ?? null);

    new Chart(document.getElementById('grafikBerat'), {
        type: 'line',
        data: {
            labels: umur_bulan,
            datasets: [{
                    label: 'Gizi Buruk (≤ -3 SD)',
                    data: zonaHitam,
                    backgroundColor: 'rgba(0,0,0,0.35)',
                    borderColor: 'transparent',
                    pointRadius: 0,
                    fill: 'origin'
                },
                {
                    label: 'Gizi Kurang (-3 s/d -2 SD)',
                    data: zonaKuning,
                    backgroundColor: 'rgba(250,204,21,0.35)',
                    borderColor: 'transparent',
                    pointRadius: 0,
                    fill: '-1'
                },
                {
                    label: 'Gizi Baik (-2 s/d +2 SD)',
                    data: zonaHijau,
                    backgroundColor: 'rgba(34,197,94,0.30)',
                    borderColor: 'transparent',
                    pointRadius: 0,
                    fill: '-1'
                },
                {
                    label: 'Berat Badan Anak (Kg)',
                    data: berat,
                    borderColor: '#16A34A',
                    backgroundColor: 'rgba(22,163,74,0.2)',
                    pointBackgroundColor: warnaTitik,
                    pointBorderColor: warnaTitik,
                    pointRadius: 6,
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                }
            ]

        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false
                }
            }
        }
    });

    new Chart(document.getElementById('grafikTinggi'), {
        type: 'line',
        data: {
            labels: umur_bulan,
            datasets: [{
                label: 'Tinggi Badan (cm)',
                data: tinggi,
                borderColor: '#16A34A',
                backgroundColor: 'rgba(37,99,235,0.2)',
                borderWidth: 2,
                tension: 0.3,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: warnaTitik,
                pointBorderColor: warnaTitik
            }]

        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false
                }
            }
        }
    });
    </script>

    <a href="logout_user.php" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?')">
        Logout
    </a>

</body>

</html>
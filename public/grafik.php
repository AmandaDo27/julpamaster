<?php
include 'auth_check.php';
include 'config.php';

$id_anak = $_GET['id_anak'] ?? 0;
if ($id_anak <= 0) {
    echo "<script>alert('ID anak tidak valid'); window.location='rekammedis.php';</script>";
    exit;
}

// Ambil data anak
$q_anak = $conn->query("SELECT nama_anak FROM data_anak WHERE id_anak='$id_anak'");
$anak = $q_anak->fetch_assoc();

if (!$anak) {
    echo "<script>alert('Data anak tidak ditemukan'); window.location='rekammedis.php';</script>";
    exit;
}

// Ambil data kunjungan anak
$q_data = $conn->query("SELECT umur, berat_badan, tinggi_badan 
                        FROM data_kunjungan 
                        WHERE id_anak = '$id_anak' 
                        ORDER BY umur ASC");

$data_umur = [];
$data_berat = [];
$data_tinggi = [];

while ($row = $q_data->fetch_assoc()) {
    $data_umur[] = (int)$row['umur'];
    $data_berat[] = (float)$row['berat_badan'];
    $data_tinggi[] = (float)$row['tinggi_badan'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Grafik Pertumbuhan Anak</title>
    <link href="css/output.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <div class="bg-teal-400 text-white text-2xl font-bold py-4 px-6 rounded-t-xl text-center">
        Grafik Pertumbuhan <?= htmlspecialchars($anak['nama_anak']); ?>
    </div>

    <div class="bg-[#E8FCFC] p-6 rounded-b-xl shadow-md mt-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Grafik Berat Badan -->
            <div class="bg-white rounded-xl p-4 shadow">
                <h2 class="text-center font-semibold mb-2">Berat Badan (kg)</h2>
                <canvas id="chartBerat"></canvas>
            </div>

            <!-- Grafik Tinggi Badan -->
            <div class="bg-white rounded-xl p-4 shadow">
                <h2 class="text-center font-semibold mb-2">Tinggi Badan (cm)</h2>
                <canvas id="chartTinggi"></canvas>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="detail_anak.php?id_anak=<?= $id_anak; ?>"
                class="bg-teal-400 hover:bg-teal-500 text-white font-semibold px-6 py-2 rounded-md">
                ← KEMBALI
            </a>
        </div>
    </div>

    <script>
    const umurData = <?= json_encode($data_umur); ?>;
    const beratData = <?= json_encode($data_berat); ?>;
    const tinggiData = <?= json_encode($data_tinggi); ?>;

    // === Grafik Berat Badan ===
    new Chart(document.getElementById('chartBerat'), {
        type: 'line',
        data: {
            labels: umurData,
            datasets: [{
                label: 'Berat Badan Anak (kg)',
                data: beratData,
                borderColor: '#14B8A6',
                backgroundColor: 'rgba(20, 184, 166, 0.2)',
                fill: true,
                tension: 0.3,
                pointStyle: 'circle',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Umur (bulan)'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Berat Badan (kg)'
                    },
                    beginAtZero: true
                }
            }
        }
    });

    // === Grafik Tinggi Badan ===
    new Chart(document.getElementById('chartTinggi'), {
        type: 'line',
        data: {
            labels: umurData,
            datasets: [{
                label: 'Tinggi Badan Anak (cm)',
                data: tinggiData,
                borderColor: '#14B8A6',
                backgroundColor: 'rgba(20, 184, 166, 0.2)',
                fill: true,
                tension: 0.3,
                pointStyle: 'circle',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Umur (bulan)'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Tinggi Badan (cm)'
                    },
                    beginAtZero: true
                }
            }
        }
    });
    </script>

</body>

</html>
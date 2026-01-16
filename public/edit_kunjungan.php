<?php
include 'auth_check.php';
include 'config.php';

$id_kunjungan = $_GET['id_kunjungan'] ?? 0;

// Ambil data kunjungan
$query = mysqli_query($conn, "SELECT * FROM data_kunjungan WHERE id_kunjungan='$id_kunjungan'");
$kunjungan = mysqli_fetch_assoc($query);

// Jika tidak ditemukan
if (!$kunjungan) {
    echo "<script>alert('Data kunjungan tidak ditemukan'); window.location='rekam_medis.php';</script>";
    exit;
}

// Ambil data anak
$id_anak = $kunjungan['id_anak'];
$qAnak = mysqli_query($conn, "SELECT * FROM data_anak WHERE id_anak='$id_anak'");
$anak = mysqli_fetch_assoc($qAnak);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'];
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $lingkar_kepala = $_POST['lingkar_kepala'];
    $lingkar_lengan = $_POST['lingkar_lengan'];
    $status_gizi = $_POST['status_gizi'];
    $catatan = $_POST['catatan'];

    $update = mysqli_query($conn, "UPDATE data_kunjungan SET 
        tanggal_kunjungan='$tanggal_kunjungan',
        berat_badan='$berat_badan',
        tinggi_badan='$tinggi_badan',
        lingkar_kepala='$lingkar_kepala',
        lingkar_lengan='$lingkar_lengan',
        status_gizi='$status_gizi',
        catatan='$catatan'
        WHERE id_kunjungan='$id_kunjungan'");

    if ($update) {
        echo "<script>alert('Data kunjungan berhasil diperbarui'); window.location='detail_anak.php?id_anak={$kunjungan['id_anak']}';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Kunjungan</title>
    <link href="css/output.css" rel="stylesheet">
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <div class="bg-teal-400 text-black text-xl font-bold py-4 px-6 rounded-t-xl">
        Edit Data Kunjungan
    </div>

    <form method="POST" class="p-6 bg-white rounded-b-xl shadow-md">

        <div class="space-y-4">

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Hari/Tanggal</label>
                <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                    value="<?= htmlspecialchars($kunjungan['tanggal_kunjungan']) ?>" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Berat Badan</label>
                <input type="number" step="0.01" name="berat_badan" id="berat_badan"
                    value="<?= htmlspecialchars($kunjungan['berat_badan']) ?>" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Tinggi Badan</label>
                <input type="number" step="0.01" name="tinggi_badan"
                    value="<?= htmlspecialchars($kunjungan['tinggi_badan']) ?>" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Lingkar Kepala</label>
                <input type="number" step="0.01" name="lingkar_kepala"
                    value="<?= htmlspecialchars($kunjungan['lingkar_kepala']) ?>" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Lingkar Lengan</label>
                <input type="number" step="0.01" name="lingkar_lengan"
                    value="<?= htmlspecialchars($kunjungan['lingkar_lengan']) ?>" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Status Gizi (otomatis)</label>
                <input type="text" name="status_gizi" id="status_gizi"
                    value="<?= htmlspecialchars($kunjungan['status_gizi']) ?>" readonly
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-start">
                <label class="font-semibold w-1/4 mt-3">Catatan</label>
                <textarea name="catatan" rows="3"
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none"><?= htmlspecialchars($kunjungan['catatan']) ?></textarea>
            </div>
        </div>

        <div class="flex justify-end space-x-4 mt-8">
            <button type="submit" class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">
                SIMPAN PERUBAHAN
            </button>
            <a href="detail_anak.php?id_anak=<?= $kunjungan['id_anak'] ?>"
                class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">
                KEMBALI
            </a>
        </div>
    </form>

    <script>
    /* DATA WHO SAMA DENGAN TAMBAH_KUNJUNGAN */
    const whoData = {
        "laki-laki": {
            0: [3.3, 0.4],
            1: [4.5, 0.6],
            2: [5.6, 0.7],
            3: [6.4, 0.8],
            4: [7.0, 0.8],
            5: [7.5, 0.9],
            6: [7.9, 0.9],
            7: [8.3, 1.0],
            8: [8.6, 1.0],
            9: [8.9, 1.1],
            10: [9.2, 1.1],
            11: [9.4, 1.1],
            12: [9.6, 1.2],
            15: [10.3, 1.3],
            18: [11.0, 1.4],
            24: [12.2, 1.6],
            30: [13.3, 1.7],
            36: [14.3, 1.8],
            42: [15.3, 1.9],
            48: [16.3, 2.0],
            54: [17.2, 2.1],
            60: [18.3, 2.2]
        },
        "perempuan": {
            0: [3.2, 0.4],
            1: [4.2, 0.5],
            2: [5.1, 0.6],
            3: [5.8, 0.7],
            4: [6.4, 0.7],
            5: [6.9, 0.8],
            6: [7.3, 0.8],
            7: [7.6, 0.9],
            8: [7.9, 0.9],
            9: [8.2, 1.0],
            10: [8.5, 1.0],
            11: [8.7, 1.0],
            12: [8.9, 1.1],
            15: [9.9, 1.2],
            18: [10.5, 1.3],
            24: [11.5, 1.5],
            30: [12.4, 1.6],
            36: [13.3, 1.7],
            42: [14.1, 1.8],
            48: [14.8, 1.9],
            54: [15.5, 2.0],
            60: [16.1, 2.1]
        }
    };

    const jenisKelamin = "<?= strtolower($anak['jenis_kelamin']); ?>";
    const tanggalLahir = new Date("<?= $anak['tanggal_lahir']; ?>");
    const tanggalInput = document.getElementById('tanggal_kunjungan');
    const beratInput = document.getElementById('berat_badan');

    function hitungUmurBulan(tglLahir, tglKunjungan) {
        let diff = (tglKunjungan.getFullYear() - tglLahir.getFullYear()) * 12;
        diff += tglKunjungan.getMonth() - tglLahir.getMonth();
        return diff < 0 ? 0 : diff;
    }

    function hitungStatusGizi() {
        const berat = parseFloat(beratInput.value);
        const tglKunjungan = new Date(tanggalInput.value);

        if (isNaN(berat) || tanggalInput.value === "") return;

        const umurBulan = hitungUmurBulan(tanggalLahir, tglKunjungan);
        const dataUmur = whoData[jenisKelamin];
        let umurTerdekat = 0;

        for (let u in dataUmur) {
            if (umurBulan >= u) umurTerdekat = u;
        }

        const [M, SD] = dataUmur[umurTerdekat];
        const Z = (berat - M) / SD;

        let status = "";
        if (Z < -3) status = "Gizi Buruk";
        else if (Z < -2) status = "Gizi Kurang";
        else if (Z <= 2) status = "Gizi Baik";
        else if (Z <= 3) status = "Gizi Lebih";
        else status = "Obesitas";

        document.getElementById('status_gizi').value = status;
    }

    beratInput.addEventListener('input', hitungStatusGizi);
    tanggalInput.addEventListener('change', hitungStatusGizi);
    // ================== HITUNG STATUS SAAT HALAMAN EDIT DIBUKA ==================
    document.addEventListener('DOMContentLoaded', hitungStatusGizi);
    </script>

</body>

</html>
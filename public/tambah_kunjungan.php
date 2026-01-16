<?php
include 'auth_check.php';
include 'config.php';
include 'functions.php'; // WAJIB (WHO TB + fungsi hitungStatusTB)

// Ambil id anak
$id_anak = $_GET['id_anak'] ?? $_POST['id_anak'] ?? '';

// Ambil data anak (AMAN)
$stmt = $conn->prepare("SELECT * FROM data_anak WHERE id_anak = ?");
$stmt->bind_param("i", $id_anak);
$stmt->execute();
$anak = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$anak) {
    die("Data anak tidak ditemukan");
}

// ================== SIMPAN DATA ==================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $tanggal_kunjungan = $_POST['tanggal_kunjungan'];
    $berat_badan       = $_POST['berat_badan'];
    $tinggi_badan      = $_POST['tinggi_badan'];
    $lingkar_kepala    = $_POST['lingkar_kepala'];
    $lingkar_lengan    = $_POST['lingkar_lengan'];
    $status_gizi       = $_POST['status_gizi']; // dari BB
    $catatan           = $_POST['catatan'];

    // ================== HITUNG UMUR (BULAN) ==================
    $lahir = new DateTime($anak['tanggal_lahir']);
    $kunjungan = new DateTime($tanggal_kunjungan);
    $selisih = $lahir->diff($kunjungan);
    $umur_bulan = ($selisih->y * 12) + $selisih->m;

    // ================== HITUNG STATUS TB (WHO) ==================
    $status_tb = hitungStatusTB(
        $tinggi_badan,
        $umur_bulan,
        $anak['jenis_kelamin'],
        $who_tb
    );

    // ================== SIMPAN KE DATABASE ==================
    $stmt = $conn->prepare("
        INSERT INTO data_kunjungan
        (id_anak, tanggal_kunjungan, berat_badan, tinggi_badan,
         lingkar_kepala, lingkar_lengan, status_gizi, status_tb, catatan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isddddsss",
        $id_anak,
        $tanggal_kunjungan,
        $berat_badan,
        $tinggi_badan,
        $lingkar_kepala,
        $lingkar_lengan,
        $status_gizi,
        $status_tb,
        $catatan
    );

    if ($stmt->execute()) {
        header("Location: detail_anak.php?id_anak=$id_anak");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data kunjungan');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Kunjungan</title>
    <link href="css/output.css" rel="stylesheet">
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <div class="bg-teal-400 text-black text-xl font-bold py-4 px-6 rounded-t-xl">
        Tambah Data Kunjungan
    </div>

    <form method="POST" class="p-6 bg-white rounded-b-xl shadow-md">
        <input type="hidden" name="id_anak" value="<?= htmlspecialchars($id_anak); ?>">

        <div class="space-y-4">

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Hari/Tanggal</label>
                <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Berat Badan</label>
                <input type="number" step="0.01" name="berat_badan" id="berat_badan" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Tinggi Badan</label>
                <input type="number" step="0.01" name="tinggi_badan" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Lingkar Kepala</label>
                <input type="number" step="0.01" name="lingkar_kepala" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Lingkar Lengan</label>
                <input type="number" step="0.01" name="lingkar_lengan" required
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Status Gizi (otomatis)</label>
                <input type="text" name="status_gizi" id="status_gizi" readonly
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Z-Score</label>
                <input type="text" id="z_score" readonly class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-center">
                <label class="font-semibold w-1/4">Zona Gizi</label>
                <input type="text" id="zona_gizi" readonly class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none">
            </div>

            <div class="flex justify-between items-start">
                <label class="font-semibold w-1/4">Catatan</label>
                <textarea name="catatan" rows="3" class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg outline-none"></textarea>
            </div>
        </div>

        <div class="flex justify-end space-x-4 mt-8">
            <button type="submit"
                class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">SIMPAN</button>
            <a href="detail_anak.php?id_anak=<?= $id_anak; ?>"
                class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">KEMBALI</a>
        </div>
    </form>

    <script>
    function hitungZScore(berat, umur, data) {
        const M = data["median"][umur];
        const SD = (data["+2"][umur] - M) / 2;

        if (!M || !SD || SD === 0) return null;

        return ((berat - M) / SD).toFixed(2);
    }
    /* ================= DATA WHO BB/U ================= */
    const whoBB = {
        "laki-laki": {
            "-3": {
                0: 2.1,
                1: 2.9,
                2: 3.8,
                3: 4.4,
                4: 4.9,
                5: 5.3,
                6: 5.7,
                7: 5.9,
                8: 6.2,
                9: 6.4,
                10: 6.6,
                11: 6.8,
                12: 6.9,
                13: 7.1,
                14: 7.2,
                15: 7.4,
                16: 7.5,
                17: 7.7,
                18: 7.8,
                19: 8.0,
                20: 8.1,
                21: 8.2,
                22: 8.4,
                23: 8.5,
                24: 8.6,
                25: 8.8,
                26: 8.9,
                27: 9.0,
                28: 9.1,
                29: 9.2,
                30: 9.4,
                31: 9.5,
                32: 9.6,
                33: 9.7,
                34: 9.8,
                35: 9.9,
                36: 10.0,
                37: 10.1,
                38: 10.2,
                39: 10.3,
                40: 10.4,
                41: 10.5,
                42: 10.6,
                43: 10.7,
                44: 10.8,
                45: 10.9,
                46: 11.0,
                47: 11.1,
                48: 11.2,
                49: 11.3,
                50: 11.4,
                51: 11.5,
                52: 11.6,
                53: 11.7,
                54: 11.8,
                55: 11.9,
                56: 12.0,
                57: 12.1,
                58: 12.2,
                59: 12.3,
                60: 12.4
            },
            "-2": {
                0: 2.5,
                1: 3.4,
                2: 4.3,
                3: 5.0,
                4: 5.6,
                5: 6.0,
                6: 6.4,
                7: 6.7,
                8: 6.9,
                9: 7.1,
                10: 7.4,
                11: 7.6,
                12: 7.7,
                13: 7.9,
                14: 8.1,
                15: 8.3,
                16: 8.4,
                17: 8.6,
                18: 8.8,
                19: 8.9,
                20: 9.1,
                21: 9.2,
                22: 9.4,
                23: 9.5,
                24: 9.7,
                25: 9.8,
                26: 10.0,
                27: 10.1,
                28: 10.2,
                29: 10.4,
                30: 10.5,
                31: 10.7,
                32: 10.8,
                33: 10.9,
                34: 11.0,
                35: 11.2,
                36: 11.3,
                37: 11.4,
                38: 11.5,
                39: 11.6,
                40: 11.8,
                41: 11.9,
                42: 12.0,
                43: 12.1,
                44: 12.2,
                45: 12.4,
                46: 12.5,
                47: 12.6,
                48: 12.7,
                49: 12.8,
                50: 12.9,
                51: 13.1,
                52: 13.2,
                53: 13.3,
                54: 13.4,
                55: 13.5,
                56: 13.6,
                57: 13.7,
                58: 13.8,
                59: 14.0,
                60: 14.1
            },
            "median": {
                0: 3.3,
                1: 4.5,
                2: 5.6,
                3: 6.4,
                4: 7.0,
                5: 7.5,
                6: 7.9,
                7: 8.3,
                8: 8.6,
                9: 8.9,
                10: 9.2,
                11: 9.4,
                12: 9.6,
                13: 9.9,
                14: 10.1,
                15: 10.3,
                16: 10.5,
                17: 10.7,
                18: 10.9,
                19: 11.1,
                20: 11.3,
                21: 11.5,
                22: 11.8,
                23: 12.0,
                24: 12.2,
                25: 12.4,
                26: 12.5,
                27: 12.7,
                28: 12.9,
                29: 13.1,
                30: 13.3,
                31: 13.5,
                32: 13.7,
                33: 13.8,
                34: 14.0,
                35: 14.2,
                36: 14.3,
                37: 14.5,
                38: 14.7,
                39: 14.8,
                40: 15.0,
                41: 15.2,
                42: 15.3,
                43: 15.5,
                44: 15.7,
                45: 15.8,
                46: 16.0,
                47: 16.2,
                48: 16.3,
                49: 16.5,
                50: 16.7,
                51: 16.8,
                52: 17.0,
                53: 17.2,
                54: 17.3,
                55: 17.5,
                56: 17.7,
                57: 17.8,
                58: 18.0,
                59: 18.2,
                60: 18.3
            },
            "+2": {
                0: 4.4,
                1: 5.8,
                2: 7.1,
                3: 8.0,
                4: 8.7,
                5: 9.3,
                6: 9.8,
                7: 10.3,
                8: 10.7,
                9: 11.0,
                10: 11.4,
                11: 11.7,
                12: 12.0,
                13: 12.3,
                14: 12.6,
                15: 12.8,
                16: 13.1,
                17: 13.4,
                18: 13.7,
                19: 13.9,
                20: 14.2,
                21: 14.5,
                22: 14.7,
                23: 15.0,
                24: 15.3,
                25: 15.5,
                26: 15.8,
                27: 16.1,
                28: 16.3,
                29: 16.6,
                30: 16.9,
                31: 17.1,
                32: 17.4,
                33: 17.6,
                34: 17.8,
                35: 18.1,
                36: 18.3,
                37: 18.6,
                38: 18.8,
                39: 19.0,
                40: 19.3,
                41: 19.5,
                42: 19.7,
                43: 20.0,
                44: 20.2,
                45: 20.5,
                46: 20.7,
                47: 20.9,
                48: 21.2,
                49: 21.4,
                50: 21.7,
                51: 21.9,
                52: 22.2,
                53: 22.4,
                54: 22.7,
                55: 22.9,
                56: 23.2,
                57: 23.4,
                58: 23.7,
                59: 23.9,
                60: 24.2
            },
            "+3": {
                0: 5.0,
                1: 6.6,
                2: 8.0,
                3: 9.0,
                4: 9.7,
                5: 10.4,
                6: 10.9,
                7: 11.4,
                8: 11.9,
                9: 12.3,
                10: 12.7,
                11: 13.0,
                12: 13.3,
                13: 13.7,
                14: 14.0,
                15: 14.3,
                16: 14.6,
                17: 14.9,
                18: 15.3,
                19: 15.6,
                20: 15.9,
                21: 16.2,
                22: 16.5,
                23: 16.8,
                24: 17.1,
                25: 17.5,
                26: 17.8,
                27: 18.1,
                28: 18.4,
                29: 18.7,
                30: 19.0,
                31: 19.3,
                32: 19.6,
                33: 19.9,
                34: 20.2,
                35: 20.4,
                36: 20.7,
                37: 21.0,
                38: 21.3,
                39: 21.6,
                40: 21.9,
                41: 22.1,
                42: 22.4,
                43: 22.7,
                44: 23.0,
                45: 23.3,
                46: 23.6,
                47: 23.9,
                48: 24.2,
                49: 24.5,
                50: 24.8,
                51: 25.1,
                52: 25.4,
                53: 25.7,
                54: 26.0,
                55: 26.3,
                56: 26.6,
                57: 26.9,
                58: 27.2,
                59: 27.6,
                60: 27.9
            }
        },

        "perempuan": {
            "-3": {
                0: 2.0,
                1: 2.7,
                2: 3.4,
                3: 4.0,
                4: 4.4,
                5: 4.8,
                6: 5.1,
                7: 5.3,
                8: 5.6,
                9: 5.8,
                10: 5.9,
                11: 6.1,
                12: 6.3,
                13: 6.4,
                14: 6.6,
                15: 6.7,
                16: 6.9,
                17: 7.0,
                18: 7.2,
                19: 7.3,
                20: 7.5,
                21: 7.6,
                22: 7.8,
                23: 7.9,
                24: 8.1,
                25: 8.2,
                26: 8.4,
                27: 8.5,
                28: 8.6,
                29: 8.8,
                30: 8.9,
                31: 9.0,
                32: 9.1,
                33: 9.3,
                34: 9.4,
                35: 9.5,
                36: 9.6,
                37: 9.7,
                38: 9.8,
                39: 9.9,
                40: 10.1,
                41: 10.2,
                42: 10.3,
                43: 10.4,
                44: 10.5,
                45: 10.6,
                46: 10.7,
                47: 10.8,
                48: 10.9,
                49: 11.0,
                50: 11.1,
                51: 11.2,
                52: 11.3,
                53: 11.4,
                54: 11.5,
                55: 11.6,
                56: 11.7,
                57: 11.8,
                58: 11.9,
                59: 12.0,
                60: 12.1
            },
            "-2": {
                0: 2.4,
                1: 3.2,
                2: 3.9,
                3: 4.5,
                4: 5.0,
                5: 5.4,
                6: 5.7,
                7: 6.0,
                8: 6.3,
                9: 6.5,
                10: 6.7,
                11: 6.9,
                12: 7.0,
                13: 7.2,
                14: 7.4,
                15: 7.6,
                16: 7.7,
                17: 7.9,
                18: 8.1,
                19: 8.2,
                20: 8.4,
                21: 8.6,
                22: 8.7,
                23: 8.9,
                24: 9.0,
                25: 9.2,
                26: 9.4,
                27: 9.5,
                28: 9.7,
                29: 9.8,
                30: 10.0,
                31: 10.1,
                32: 10.3,
                33: 10.4,
                34: 10.5,
                35: 10.7,
                36: 10.8,
                37: 10.9,
                38: 11.1,
                39: 11.2,
                40: 11.3,
                41: 11.5,
                42: 11.6,
                43: 11.7,
                44: 11.8,
                45: 12.0,
                46: 12.1,
                47: 12.2,
                48: 12.3,
                49: 12.4,
                50: 12.6,
                51: 12.7,
                52: 12.8,
                53: 12.9,
                54: 13.0,
                55: 13.2,
                56: 13.3,
                57: 13.4,
                58: 13.5,
                59: 13.6,
                60: 13.7
            },
            "median": {
                0: 3.2,
                1: 4.2,
                2: 5.1,
                3: 5.8,
                4: 6.4,
                5: 6.9,
                6: 7.3,
                7: 7.6,
                8: 7.9,
                9: 8.2,
                10: 8.5,
                11: 8.7,
                12: 8.9,
                13: 9.2,
                14: 9.4,
                15: 9.6,
                16: 9.8,
                17: 10.0,
                18: 10.2,
                19: 10.4,
                20: 10.6,
                21: 10.9,
                22: 11.1,
                23: 11.3,
                24: 11.5,
                25: 11.7,
                26: 11.9,
                27: 12.1,
                28: 12.3,
                29: 12.5,
                30: 12.7,
                31: 12.9,
                32: 13.1,
                33: 13.3,
                34: 13.5,
                35: 13.7,
                36: 13.9,
                37: 14.0,
                38: 14.2,
                39: 14.4,
                40: 14.6,
                41: 14.8,
                42: 15.0,
                43: 15.2,
                44: 15.3,
                45: 15.5,
                46: 15.7,
                47: 15.9,
                48: 16.1,
                49: 16.3,
                50: 16.4,
                51: 16.6,
                52: 16.8,
                53: 17.0,
                54: 17.2,
                55: 17.3,
                56: 17.5,
                57: 17.7,
                58: 17.9,
                59: 18.0,
                60: 18.2
            },
            "+2": {
                0: 4.2,
                1: 5.5,
                2: 6.6,
                3: 7.5,
                4: 8.2,
                5: 8.8,
                6: 9.3,
                7: 9.8,
                8: 10.2,
                9: 10.5,
                10: 10.9,
                11: 11.2,
                12: 11.5,
                13: 11.8,
                14: 12.1,
                15: 12.4,
                16: 12.6,
                17: 12.9,
                18: 13.2,
                19: 13.5,
                20: 13.7,
                21: 14.0,
                22: 14.3,
                23: 14.6,
                24: 14.8,
                25: 15.1,
                26: 15.4,
                27: 15.7,
                28: 16.0,
                29: 16.2,
                30: 16.5,
                31: 16.8,
                32: 17.1,
                33: 17.3,
                34: 17.6,
                35: 17.9,
                36: 18.1,
                37: 18.4,
                38: 18.7,
                39: 19.0,
                40: 19.2,
                41: 19.5,
                42: 19.8,
                43: 20.1,
                44: 20.4,
                45: 20.7,
                46: 20.9,
                47: 21.2,
                48: 21.5,
                49: 21.8,
                50: 22.1,
                51: 22.4,
                52: 22.6,
                53: 22.9,
                54: 23.2,
                55: 23.5,
                56: 23.8,
                57: 24.1,
                58: 24.4,
                59: 24.6,
                60: 24.9
            },
            "+3": {
                0: 4.8,
                1: 6.2,
                2: 7.5,
                3: 8.5,
                4: 9.3,
                5: 10.0,
                6: 10.6,
                7: 11.1,
                8: 11.6,
                9: 12.0,
                10: 12.4,
                11: 12.8,
                12: 13.1,
                13: 13.5,
                14: 13.8,
                15: 14.1,
                16: 14.5,
                17: 14.8,
                18: 15.1,
                19: 15.4,
                20: 15.7,
                21: 16.0,
                22: 16.4,
                23: 16.7,
                24: 17.0,
                25: 17.3,
                26: 17.7,
                27: 18.0,
                28: 18.3,
                29: 18.7,
                30: 19.0,
                31: 19.3,
                32: 19.6,
                33: 20.0,
                34: 20.3,
                35: 20.6,
                36: 20.9,
                37: 21.3,
                38: 21.6,
                39: 22.0,
                40: 22.3,
                41: 22.7,
                42: 23.0,
                43: 23.4,
                44: 23.7,
                45: 24.1,
                46: 24.5,
                47: 24.8,
                48: 25.2,
                49: 25.5,
                50: 25.9,
                51: 26.3,
                52: 26.6,
                53: 27.0,
                54: 27.4,
                55: 27.7,
                56: 28.1,
                57: 28.5,
                58: 28.8,
                59: 29.2,
                60: 29.5
            }
        }
    };

    /* ================= VARIABEL ================= */
    const jenisKelamin =
        "<?= $anak['jenis_kelamin']; ?>".toLowerCase().includes('laki') ?
        "laki-laki" :
        "perempuan";
    const tanggalLahir = new Date("<?= $anak['tanggal_lahir']; ?>");

    /* ================= FUNGSI HITUNG UMUR ================= */
    function hitungUmurBulan(lahir, kunjungan) {
        let bulan = (kunjungan.getFullYear() - lahir.getFullYear()) * 12;
        bulan += kunjungan.getMonth() - lahir.getMonth();
        return Math.min(Math.max(bulan, 0), 60);
    }

    // ================== HITUNG STATUS GIZI ==================
    function hitungStatusGizi() {
        const berat = parseFloat(document.getElementById("berat_badan").value);
        const tgl = document.getElementById("tanggal_kunjungan").value;
        if (isNaN(berat) || !tgl) return;

        const umur = hitungUmurBulan(tanggalLahir, new Date(tgl));
        const data = whoBB[jenisKelamin];

        const sdMin3 = data["-3"][umur];
        const sdMin2 = data["-2"][umur];
        const median = data["median"][umur];
        const sdPlus2 = data["+2"][umur];
        const sdPlus3 = data["+3"][umur];

        /* ===== HITUNG Z-SCORE NUMERIK ===== */
        const sd = (sdPlus2 - median) / 2;
        const zScore = ((berat - median) / sd).toFixed(2);

        let status = "";
        let zona = "";

        if (zScore < -3) {
            status = "Gizi Buruk";
            zona = "Zona Merah Tua";
        } else if (zScore < -2) {
            status = "Gizi Kurang";
            zona = "Zona Merah";
        } else if (zScore <= 2) {
            status = "Gizi Baik";
            zona = "Zona Hijau";
        } else if (zScore <= 3) {
            status = "Gizi Lebih";
            zona = "Zona Oranye";
        } else {
            status = "Obesitas";
            zona = "Zona Merah Tua (Obesitas)";
        }

        document.getElementById("status_gizi").value = status;
        document.getElementById("z_score").value = zScore;
        document.getElementById("zona_gizi").value = zona;
    }

    /* ================= EVENT ================= */
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("berat_badan")
            .addEventListener("input", hitungStatusGizi);

        document.getElementById("tanggal_kunjungan")
            .addEventListener("change", hitungStatusGizi);
    });
    </script>
</body>

</html>
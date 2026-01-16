<?php
include 'auth_check.php';
include 'config.php';
include 'functions.php';

// Validasi ID
$id_anak = isset($_GET['id_anak']) ? (int) $_GET['id_anak'] : 0;
if ($id_anak <= 0) {
    echo "<script>alert('ID anak tidak valid'); window.location='rekammedis.php';</script>";
    exit;
}

// Ambil data anak
$stmt = $conn->prepare("SELECT * FROM data_anak WHERE id_anak = ?");
$stmt->bind_param("i", $id_anak);
$stmt->execute();
$result = $stmt->get_result();
$anak = $result->fetch_assoc();
$stmt->close();

if (!$anak) {
    echo "<script>alert('Data anak tidak ditemukan'); window.location='rekammedis.php';</script>";
    exit;
}

$errors = [];

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_anak     = trim($_POST['nama_anak']);
    $nama_ibu      = trim($_POST['nama_ibu']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $alamat        = trim($_POST['alamat']);

    if ($nama_anak === '') $errors[] = "Nama anak wajib diisi.";
    if ($tanggal_lahir === '') $errors[] = "Tanggal lahir wajib diisi.";

    if ($tanggal_lahir > date('Y-m-d')) {
        $errors[] = "Tanggal lahir tidak valid.";
    }

    if (empty($errors)) {
        $update = $conn->prepare("
            UPDATE data_anak SET
                nama_anak = ?,
                nama_ibu = ?,
                jenis_kelamin = ?,
                tanggal_lahir = ?,
                alamat = ?
            WHERE id_anak = ?
        ");
        $update->bind_param(
            "sssssi",
            $nama_anak,
            $nama_ibu,
            $jenis_kelamin,
            $tanggal_lahir,
            $alamat,
            $id_anak
        );

        if ($update->execute()) {
            header("Location: detail_anak.php?id_anak=$id_anak");
            exit;
        } else {
            $errors[] = "Gagal memperbarui data.";
        }
        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Anak</title>
    <link href="css/output.css" rel="stylesheet">
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <div class="bg-teal-400 text-black text-xl font-bold py-4 px-6 rounded-t-xl">
        Edit Data Anak
    </div>

    <form method="POST" class="p-6 bg-white rounded-b-xl shadow-md">

        <?php if ($errors): ?>
        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded">
            <ul class="list-disc list-inside">
                <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="space-y-4">

            <div class="flex items-center">
                <label class="w-1/4 font-semibold">No Kartu</label>
                <input type="text" value="<?= htmlspecialchars($anak['nokartu']); ?>" readonly
                    class="w-3/4 bg-gray-200 p-3 rounded-lg">
            </div>

            <div class="flex items-center">
                <label class="w-1/4 font-semibold">Nama Anak</label>
                <input type="text" name="nama_anak" required
                    value="<?= htmlspecialchars($_POST['nama_anak'] ?? $anak['nama_anak']); ?>"
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg">
            </div>

            <div class="flex items-center">
                <label class="w-1/4 font-semibold">Nama Ibu</label>
                <input type="text" name="nama_ibu"
                    value="<?= htmlspecialchars($_POST['nama_ibu'] ?? $anak['nama_ibu']); ?>"
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg">
            </div>

            <div class="flex items-center">
                <label class="w-1/4 font-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg">
                    <option value="Laki-laki" <?= (($anak['jenis_kelamin'] == 'Laki-laki') ? 'selected' : '') ?>>
                        Laki-laki</option>
                    <option value="Perempuan" <?= (($anak['jenis_kelamin'] == 'Perempuan') ? 'selected' : '') ?>>
                        Perempuan</option>
                </select>
            </div>

            <div class="flex items-center">
                <label class="w-1/4 font-semibold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" required
                    value="<?= htmlspecialchars($_POST['tanggal_lahir'] ?? $anak['tanggal_lahir']); ?>"
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg">
            </div>

            <div class="flex items-center">
                <label class="w-1/4 font-semibold">Umur</label>
                <input type="text" id="umur" readonly class="w-3/4 bg-gray-200 p-3 rounded-lg">
            </div>

            <div class="flex items-start">
                <label class="w-1/4 font-semibold">Alamat</label>
                <textarea name="alamat" rows="3"
                    class="w-3/4 bg-[#D6F7F7] p-3 rounded-lg"><?= htmlspecialchars($_POST['alamat'] ?? $anak['alamat']); ?></textarea>
            </div>

        </div>

        <div class="flex justify-end mt-8 gap-4">
            <a href="detail_anak.php?id_anak=<?= $id_anak ?>"
                class="bg-teal-400 px-6 py-2 rounded-md font-semibold">Kembali</a>
            <button type="submit" class="bg-teal-400 px-6 py-2 rounded-md font-semibold">Simpan</button>
        </div>

    </form>

    <script>
    function hitungUmur(tanggal) {
        const lahir = new Date(tanggal);
        const now = new Date();

        let bulan = (now.getFullYear() - lahir.getFullYear()) * 12 + (now.getMonth() - lahir.getMonth());
        if (now.getDate() < lahir.getDate()) bulan--;

        if (bulan < 0) bulan = 0;

        const th = Math.floor(bulan / 12);
        const bl = bulan % 12;

        return th > 0 ? `${th} tahun ${bl} bulan` : `${bl} bulan`;
    }

    function refreshUmur() {
        const tgl = document.getElementById('tanggal_lahir').value;
        document.getElementById('umur').value = hitungUmur(tgl);
    }

    document.getElementById('tanggal_lahir').addEventListener('change', refreshUmur);
    window.onload = refreshUmur;
    </script>

</body>

</html>
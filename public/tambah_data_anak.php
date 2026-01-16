<?php
include 'auth_check.php';
include 'config.php';
include 'functions.php';

// Jika aksi batal
if (isset($_GET['aksi']) && $_GET['aksi'] == 'batal') {
    mysqli_query($conn, "DELETE FROM tmprfid");
    header("Location: rekammedis.php");
    exit;
}

// Proses simpan data
if (isset($_POST['btnSimpan'])) {

    $nokartu        = $_POST['nokartu'] ?? '';
    $nama_ibu       = $_POST['nama_ibu'];
    $nama_anak      = $_POST['nama_anak'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $alamat         = $_POST['alamat'];

    // Validasi sederhana tanggal lahir
    if ($tanggal_lahir > date('Y-m-d')) {
        echo "<script>alert('Tanggal lahir tidak valid');</script>";
        exit;
    }

    // Simpan data (umur TIDAK disimpan, dihitung dinamis)
    $simpan = mysqli_query($conn, "
        INSERT INTO data_anak 
        (nokartu, nama_ibu, nama_anak, jenis_kelamin, tanggal_lahir, alamat)
        VALUES 
        ('$nokartu', '$nama_ibu', '$nama_anak', '$jenis_kelamin', '$tanggal_lahir', '$alamat')
    ");

    if ($simpan) {
        mysqli_query($conn, "DELETE FROM tmprfid");
        echo "
        <script>
            alert('Data Berhasil Disimpan');
            location.replace('rekammedis.php');
        </script>";
    } else {
        echo "
        <script>
            alert('Data Gagal Disimpan');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Anak</title>
    <link href="css/output.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script type="text/javascript">
    $(document).ready(function() {
        function loadRFID() {
            $("#norfid").load("nokartu.php", function() {
                // Ambil nilai RFID dan masukkan ke hidden input
                let nomor = $("#norfid").text().trim();
                $("#nokartu").val(nomor);
                setTimeout(loadRFID, 1000);
            });
        }
        loadRFID();
    });

    function batal() {
        if (confirm("Apakah Anda yakin ingin membatalkan pengisian data?")) {
            window.location.href = "?aksi=batal";
        }
    }
    </script>
</head>

<body class="font-inter bg-white min-h-screen">

    <!-- Header -->
    <div class="bg-[#59E1D2] text-black font-semibold text-2xl px-10 py-6 shadow-md">
        Tambah Data Anak
    </div>

    <!-- Form -->
    <div class="max-w-3xl mx-auto mt-10 px-10">
        <form method="POST" class="space-y-6">

            <!-- Hidden input RFID -->
            <input type="hidden" name="nokartu" id="nokartu">

            <!-- Tampilan RFID -->
            <div id="norfid" class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 text-gray-700">
                <p class="text-gray-500">Tempelkan kartu RFID...</p>
            </div>

            <input type="text" name="nama_ibu" placeholder="Nama Ibu" required
                class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 placeholder-gray-500 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none">

            <input type="text" name="nama_anak" placeholder="Nama Anak" required
                class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 placeholder-gray-500 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none">

            <select name="jenis_kelamin" required
                class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none">
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <input type="date" name="tanggal_lahir" required
                class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none">

            <textarea name="alamat" placeholder="Alamat" required
                class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 h-24 placeholder-gray-500 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none"></textarea>

            <!-- Tombol -->
            <div class="flex justify-center gap-4 pt-6">
                <button type="submit" name="btnSimpan"
                    class="bg-[#59E1D2] hover:bg-[#4AD5C5] text-black font-semibold py-3 px-8 rounded-md transition">
                    SIMPAN DATA
                </button>

                <button type="button" onclick="batal()"
                    class="bg-red-400 hover:bg-red-500 text-white font-semibold py-3 px-8 rounded-md transition">
                    BATALKAN
                </button>
            </div>

        </form>
    </div>

</body>

</html>
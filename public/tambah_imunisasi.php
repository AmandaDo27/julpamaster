<?php
include 'auth_check.php';
include 'config.php';

$id_anak = $_GET['id_anak'] ?? '';

// ========================
//  AMBIL DATA ANAK & UMUR
// ========================
$q = mysqli_query($conn,"SELECT nama_anak, tanggal_lahir FROM data_anak WHERE id_anak='$id_anak'");
$anak = mysqli_fetch_assoc($q);

$tanggal_lahir = $anak['tanggal_lahir'];

$lahir = new DateTime($tanggal_lahir);
$today = new DateTime();
$diff = $lahir->diff($today);
$umur_bulan = ($diff->y * 12) + $diff->m;

// ========================
//   SIMPAN DATA (POST)
// ========================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_anak = $_POST['id_anak'];
    $jenis_vaksin = $_POST['jenis_vaksin'];
    $tanggal_vaksin = $_POST['tanggal_vaksin'];
    $petugas = $_POST['petugas'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $sql = "INSERT INTO jadwal_imunisasi (id_anak, jenis_vaksin, tanggal_vaksin, petugas, status, keterangan)
            VALUES ('$id_anak', '$jenis_vaksin', '$tanggal_vaksin', '$petugas', '$status', '$keterangan')";

    if (mysqli_query($conn, $sql)) {
        header("Location: detail_anak.php?id_anak=$id_anak");
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan jadwal imunisasi!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal Imunisasi</title>
    <link href="css/output.css" rel="stylesheet">

    <style>
    .vaksin-box {
        background: #b5f2ed;
        padding: 30px;
        border-radius: 35px;
        display: flex;
        justify-content: space-between;
        gap: 40px;
        margin-top: 10px;
    }

    .vaksin-col label {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }
    </style>
</head>

<body class="bg-white min-h-screen px-10 py-10 font-inter">

    <div class="bg-teal-400 text-black text-xl font-bold py-4 px-6 rounded-t-xl">
        Tambah Jadwal Imunisasi - <?= $anak['nama_anak'] ?>
    </div>

    <form method="POST" class="p-6 bg-white rounded-b-xl shadow-md">

        <input type="hidden" name="id_anak" value="<?= $id_anak ?>">

        <!-- INFO UMUR -->
        <div class="bg-teal-100 p-3 rounded mb-3 text-sm">
            <b>Umur Anak:</b> <?= $umur_bulan ?> bulan
        </div>

        <!-- PILIH KATEGORI -->
        <label class="font-semibold">Pilih Kategori</label>
        <select id="kategoriVaksin" class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="bayi">Imunisasi Bayi</option>
            <option value="lanjutan">Imunisasi Lanjutan</option>
            <option value="tambahan">Imunisasi Tambahan</option>
        </select>

        <!-- KOLOM VAKSIN -->
        <div id="kotakVaksin" style="display:none;">
            <div class="vaksin-box" id="vaksinContainer"></div>
        </div>

        <!-- TANGGAL -->
        <div class="mt-4">
            <label class="font-semibold">Tanggal Vaksin</label>
            <input type="date" name="tanggal_vaksin" required class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2">
        </div>

        <!-- PETUGAS -->
        <div class="mt-4">
            <label class="font-semibold">Petugas</label>
            <input type="text" name="petugas" required class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2">
        </div>

        <!-- STATUS -->
        <div class="mt-4">
            <label class="font-semibold">Status</label>
            <div class="flex gap-4 mt-2">
                <label class="flex items-center gap-2 bg-[#D6F7F7] px-4 py-2 rounded-lg cursor-pointer">
                    <input type="radio" name="status" value="Sudah" checked> Sudah
                </label>
                <label class="flex items-center gap-2 bg-[#D6F7F7] px-4 py-2 rounded-lg cursor-pointer">
                    <input type="radio" name="status" value="Belum"> Belum
                </label>
            </div>
        </div>

        <!-- KETERANGAN OTOMATIS -->
        <div class="mt-4">
            <label class="font-semibold">Keterangan (Otomatis)</label>
            <input type="text" id="keterangan" name="keterangan" readonly
                class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2 text-gray-700">
        </div>

        <div class="flex justify-end gap-4 mt-8">
            <button type="submit" class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">
                SIMPAN
            </button>
            <a href="detail_anak.php?id_anak=<?= $id_anak ?>"
                class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">
                KEMBALI
            </a>
        </div>

    </form>
    <script>
    const umurAnak = <?= $umur_bulan ?>;

    // RENTANG USIA IDEAL (bulan)
    const jadwalUsia = {
        "Hepatitis B (<24 Jam)": {
            min: 0,
            max: 0
        },
        "BCG (0 Bulan - 11 Bulan)": {
            min: 0,
            max: 11
        },
        "Polio Tetes 1 (2 Bulan - 11 Bulan)": {
            min: 2,
            max: 11
        },
        "DPT-HB-Hib 1 (2 Bulan - 11 Bulan)": {
            min: 2,
            max: 11
        },
        "Polio Tetes 2 (2 Bulan - 11 Bulan)": {
            min: 2,
            max: 11
        },
        "Rotavirus 1 (2 Bulan - 6 Bulan)": {
            min: 2,
            max: 6
        },
        "PCV 1 (2 Bulan - 11 Bulan)": {
            min: 2,
            max: 11
        },
        "DPT-HB-Hib 2 (3 Bulan - 11 Bulan)": {
            min: 3,
            max: 11
        },
        "Polio Tetes 3 (3 Bulan - 11 Bulan)": {
            min: 3,
            max: 11
        },
        "Rotavirus 2 (3 Bulan - 6 Bulan)": {
            min: 3,
            max: 6
        },
        "PCV 2 (3 Bulan - 11 Bulan)": {
            min: 3,
            max: 11
        },
        "DPT-HB-Hib 3 (4 Bulan - 11 Bulan)": {
            min: 4,
            max: 11
        },
        "Polio Tetes 4 (4 Bulan - 11 Bulan)": {
            min: 4,
            max: 11
        },
        "IPV 1 (2 Bulan - 9 Bulan)": {
            min: 2,
            max: 9
        },
        "Rotavirus 3 (4 Bulan - 6 Bulan)": {
            min: 4,
            max: 6
        },
        "MR (9 Bulan - 11 Bulan)": {
            min: 9,
            max: 11
        },
        "IPV 2 (3 Bulan - 9 Bulan)": {
            min: 3,
            max: 9
        },
        "IPV 3 (4 Bulan - 9 Bulan)": {
            min: 4,
            max: 9
        },
        "JE (10 Bulan - 10 Bulan)": {
            min: 10,
            max: 10
        },
        "PCV 3 (12 Bulan - 23 Bulan)": {
            min: 12,
            max: 23
        },
        "DPT-HB-Hib Lanjutan (18 bulan - 23 Bulan)": {
            min: 18,
            max: 23
        },
        "MR Lanjutan (18 bulan - 23 Bulan)": {
            min: 18,
            max: 23
        },
        "Influenza": {
            min: 6,
            max: 999
        },
        "Hepatitis A": {
            min: 12,
            max: 999
        },
        "Tifoid": {
            min: 24,
            max: 999
        },
        "Varisela": {
            min: 12,
            max: 999
        }
    };

    // pisah kategori seperti sebelumnya
    const dataKategori = {
        bayi: Object.keys(jadwalUsia).filter(v => jadwalUsia[v].max <= 11),
        lanjutan: Object.keys(jadwalUsia).filter(v => jadwalUsia[v].min > 11 && jadwalUsia[v].max <= 23),
        tambahan: ["Influenza", "Hepatitis A", "Tifoid", "Varisela"]
    };

    // munculkan vaksin sesuai umur
    document.getElementById("kategoriVaksin").addEventListener("change", function() {
        const kategori = this.value;
        const box = document.getElementById("kotakVaksin");
        const cont = document.getElementById("vaksinContainer");
        cont.innerHTML = "";

        if (!kategori) {
            box.style.display = "none";
            return;
        }

        box.style.display = "block";

        let daftar = dataKategori[kategori].filter(v => umurAnak >= jadwalUsia[v].min);

        let tengah = Math.ceil(daftar.length / 2);
        let kiri = daftar.slice(0, tengah);
        let kanan = daftar.slice(tengah);

        const kol1 = document.createElement("div");
        kol1.className = "vaksin-col";

        kiri.forEach(v => kol1.innerHTML +=
            `<label><input type="radio" name="jenis_vaksin" value="${v}" onclick="cekWaktu('${v}')"> ${v}</label>`
        );

        const kol2 = document.createElement("div");
        kol2.className = "vaksin-col";

        kanan.forEach(v => kol2.innerHTML +=
            `<label><input type="radio" name="jenis_vaksin" value="${v}" onclick="cekWaktu('${v}')"> ${v}</label>`
        );

        cont.appendChild(kol1);
        cont.appendChild(kol2);
    });

    // CEK TEPAT WAKTU DENGAN RENTANG USIA
    function cekWaktu(vaksin) {
        const minBulan = jadwalUsia[vaksin].min;
        const maxBulan = jadwalUsia[vaksin].max;

        // Ambil tanggal lahir dari PHP
        const tglLahir = new Date("<?= $tanggal_lahir ?>");

        // Ambil tanggal yang dipilih user
        const tglVaksinInput = document.querySelector('input[name="tanggal_vaksin"]');

        tglVaksinInput.addEventListener("change", function() {
            hitungKet();
        });

        function hitungKet() {
            const tglVaksin = new Date(tglVaksinInput.value);
            if (!tglVaksinInput.value) return;

            // Tanggal ideal minimal & maksimal
            let tglMin = new Date(tglLahir);
            tglMin.setMonth(tglMin.getMonth() + minBulan);

            let tglMax = new Date(tglLahir);
            tglMax.setMonth(tglMax.getMonth() + maxBulan);

            let ket = "";

            if (tglVaksin < tglMin) {
                ket = "Terlalu Dini (Ideal: " + tglMin.toISOString().split('T')[0] +
                    " - " + tglMax.toISOString().split('T')[0] + ")";
            } else if (tglVaksin > tglMax) {
                // hitung selisih bulan terlambat
                let selisih = (tglVaksin.getFullYear() - tglMax.getFullYear()) * 12 +
                    (tglVaksin.getMonth() - tglMax.getMonth());

                ket = "Terlambat (" + selisih + " bulan dari batas maksimum)";
            } else {
                ket = "Tepat Waktu";
            }

            document.getElementById("keterangan").value = ket;
        }
    }
    </script>

</body>

</html>
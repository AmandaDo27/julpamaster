<?php
include 'auth_check.php';
include 'config.php';

$id_imunisasi = isset($_GET['id_imunisasi']) ? (int)$_GET['id_imunisasi'] : 0;
if ($id_imunisasi <= 0) {
    echo "<script>alert('ID imunisasi tidak valid'); window.location='rekam_medis.php';</script>";
    exit;
}

// ambil data imunisasi & anak
$q = mysqli_query($conn, "
    SELECT j.*, a.nama_anak, a.tanggal_lahir, j.jenis_vaksin
    FROM jadwal_imunisasi j
    JOIN data_anak a ON j.id_anak = a.id_anak
    WHERE j.id_imunisasi='$id_imunisasi'
");
$im = mysqli_fetch_assoc($q);

if (!$im) {
    echo "<script>alert('Data imunisasi tidak ditemukan'); window.location='rekammedis.php';</script>";
    exit;
}

// hitung umur bulan
$lahir = new DateTime($im['tanggal_lahir']);
$today = new DateTime();
$diff = $lahir->diff($today);
$umur_bulan = ($diff->y * 12) + $diff->m;

// proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_vaksin   = $_POST['jenis_vaksin'];
    $tanggal_vaksin = $_POST['tanggal_vaksin'];
    $petugas        = $_POST['petugas'];
    $status         = $_POST['status'];
    $keterangan     = $_POST['keterangan'];

    mysqli_query($conn, "
        UPDATE jadwal_imunisasi SET
            jenis_vaksin='$jenis_vaksin',
            tanggal_vaksin='$tanggal_vaksin',
            petugas='$petugas',
            status='$status',
            keterangan='$keterangan'
        WHERE id_imunisasi='$id_imunisasi'
    ");

    echo "<script>
            alert('Data imunisasi berhasil diperbarui');
            window.location='detail_anak.php?id_anak={$im['id_anak']}';
          </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal Imunisasi</title>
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
        Edit Jadwal Imunisasi - <?= $im['nama_anak'] ?>
    </div>

    <form method="POST" class="p-6 bg-white rounded-b-xl shadow-md">

        <!-- UMUR -->
        <div class="bg-teal-100 p-3 rounded mb-3 text-sm">
            <b>Umur Anak:</b> <?= $umur_bulan ?> bulan
        </div>

        <!-- KATEGORI -->
        <label class="font-semibold">Pilih Kategori</label>
        <select id="kategoriVaksin" class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2">
            <option value="">-- Pilih Kategori --</option>
            <option value="dasar">Imunisasi Dasar</option>
            <option value="lanjutan">Imunisasi Lanjutan</option>
            <option value="tambahan">Imunisasi Tambahan</option>
        </select>

        <!-- VAKSIN -->
        <div id="kotakVaksin" style="display:none;">
            <div class="vaksin-box" id="vaksinContainer"></div>
        </div>

        <!-- TANGGAL -->
        <div class="mt-4">
            <label class="font-semibold">Tanggal Vaksin</label>
            <input type="date" name="tanggal_vaksin" value="<?= $im['tanggal_vaksin'] ?>" required
                class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2">
        </div>

        <!-- PETUGAS -->
        <div class="mt-4">
            <label class="font-semibold">Petugas</label>
            <input type="text" name="petugas" value="<?= $im['petugas'] ?>" required
                class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2">
        </div>

        <!-- STATUS -->
        <div class="mt-4">
            <label class="font-semibold">Status</label>
            <div class="flex gap-4 mt-2">
                <label class="flex items-center gap-2 bg-[#D6F7F7] px-4 py-2 rounded-lg cursor-pointer">
                    <input type="radio" name="status" value="Sudah" <?= $im['status']=="Sudah"?"checked":"" ?>> Sudah
                </label>
                <label class="flex items-center gap-2 bg-[#D6F7F7] px-4 py-2 rounded-lg cursor-pointer">
                    <input type="radio" name="status" value="Belum" <?= $im['status']=="Belum"?"checked":"" ?>> Belum
                </label>
            </div>
        </div>

        <!-- KETERANGAN -->
        <div class="mt-4">
            <label class="font-semibold">Keterangan (Otomatis)</label>
            <input type="text" name="keterangan" id="keterangan" readonly
                value="<?= htmlspecialchars($im['keterangan'] ?? '') ?>"
                class="bg-[#D6F7F7] p-3 rounded-lg w-full mt-2 text-gray-700">
        </div>

        <!-- TOMBOL -->
        <div class="flex justify-end gap-4 mt-8">
            <button type="submit" class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">
                SIMPAN PERUBAHAN
            </button>
            <a href="detail_anak.php?id_anak=<?= $im['id_anak'] ?>"
                class="bg-teal-400 hover:bg-teal-500 text-black font-semibold px-6 py-2 rounded-md">
                KEMBALI
            </a>
        </div>

    </form>

    <script>
    const vaksinAktif = "<?= $im['jenis_vaksin'] ?>";
    const umurAnak = <?= $umur_bulan ?>;

    // ========================
    //  Data Jadwal Resmi
    // ========================
    const jadwalUsia = {
        "Hepatitis B (0-0 bulan)": {
            min: 0,
            max: 0
        },
        "BCG (0-11 bulan)": {
            min: 0,
            max: 11
        },
        "Polio Tetes 1 (0-11 bulan)": {
            min: 0,
            max: 11
        },

        "DPT-HB-Hib 1 (2-11 bulan)": {
            min: 2,
            max: 11
        },
        "Polio Tetes 2 (2-11 bulan)": {
            min: 2,
            max: 11
        },
        "Rotavirus (RV) 1 (2-6 bulan)": {
            min: 2,
            max: 6
        },
        "PCV 1 (2-11 bulan)": {
            min: 2,
            max: 11
        },

        "DPT-HB-Hib 2 (3-11 bulan)": {
            min: 3,
            max: 11
        },
        "Polio Tetes 3 (3-11 bulan)": {
            min: 3,
            max: 11
        },
        "Rotavirus (RV) 2 (3-6 bulan)": {
            min: 3,
            max: 6
        },
        "PCV 2 (3-11 bulan)": {
            min: 3,
            max: 11
        },

        "DPT-HB-Hib 3 (4-11 bulan)": {
            min: 4,
            max: 11
        },
        "Polio Tetes 4 (4-11 bulan)": {
            min: 4,
            max: 11
        },
        "Polio Suntik (IPV) 1 (4-11 bulan)": {
            min: 4,
            max: 11
        },
        "Rotavirus (RV) 3 (4-6 bulan)": {
            min: 4,
            max: 6
        },

        "Campak Rubella (MR) (9-11 bulan)": {
            min: 9,
            max: 11
        },
        "Polio Suntik (IPV) 2 (9-11 bulan)": {
            min: 9,
            max: 11
        },
        "Japanese Encephalitis (JE) (10 bulan)": {
            min: 10,
            max: 10
        },

        // LANJUTAN
        "PCV 3 (12-23 bulan)": {
            min: 12,
            max: 23
        },
        "DPT-HB-Hib Lanjutan (18-23 bulan)": {
            min: 18,
            max: 23
        },
        "Campak Rubella (MR) Lanjutan (18-23 bulan)": {
            min: 18,
            max: 23
        },

        // TAMBAHAN
        "Influenza": {
            min: 6,
            max: 999
        },
        "Hepatitis A": {
            min: 12,
            max: 999
        },
        "Varicella": {
            min: 12,
            max: 999
        }
    };

    // ========================
    //  Kategori Vaksin
    // ========================
    const dataKategori = {
        dasar: [
            "Hepatitis B (0-0 bulan)",
            "BCG (0-11 bulan)",
            "Polio Tetes 1 (0-11 bulan)",

            "DPT-HB-Hib 1 (2-11 bulan)",
            "Polio Tetes 2 (2-11 bulan)",
            "Rotavirus (RV) 1 (2-6 bulan)",
            "PCV 1 (2-11 bulan)",

            "DPT-HB-Hib 2 (3-11 bulan)",
            "Polio Tetes 3 (3-11 bulan)",
            "Rotavirus (RV) 2 (3-6 bulan)",
            "PCV 2 (3-11 bulan)",

            "DPT-HB-Hib 3 (4-11 bulan)",
            "Polio Tetes 4 (4-11 bulan)",
            "Polio Suntik (IPV) 1 (4-11 bulan)",
            "Rotavirus (RV) 3 (4-6 bulan)",

            "Campak Rubella (MR) (9-11 bulan)",
            "Polio Suntik (IPV) 2 (9-11 bulan)",
            "Japanese Encephalitis (JE) (10 bulan)"
        ],

        lanjutan: [
            "PCV 3 (12-23 bulan)",
            "DPT-HB-Hib Lanjutan (18-23 bulan)",
            "Campak Rubella (MR) Lanjutan (18-23 bulan)"
        ],

        tambahan: [
            "Influenza",
            "Hepatitis A",
            "Varicella"
        ]
    };

    // ========================
    //  TAMPILKAN KATEGORI
    // ========================
    function renderKategori(kategori) {
        const box = document.getElementById("kotakVaksin");
        const cont = document.getElementById("vaksinContainer");

        cont.innerHTML = "";
        box.style.display = kategori ? "block" : "none";

        // FIX UTAMA: aman dari error undefined
        let daftar = dataKategori[kategori].filter(v => {
            return jadwalUsia[v] && umurAnak >= jadwalUsia[v].min;
        });

        let tengah = Math.ceil(daftar.length / 2);
        let kiri = daftar.slice(0, tengah);
        let kanan = daftar.slice(tengah);

        function buatKolom(list) {
            const col = document.createElement("div");
            col.className = "vaksin-col";
            list.forEach(v =>
                col.innerHTML += `
                    <label>
                        <input type="radio" name="jenis_vaksin" value="${v}"
                        ${v === vaksinAktif ? "checked" : ""}
                        onclick="cekWaktu('${v}')"> ${v}
                    </label>`
            );
            return col;
        }

        cont.appendChild(buatKolom(kiri));
        cont.appendChild(buatKolom(kanan));
    }

    // AUTO SET kategori sesuai vaksin aktif
    function setKategoriAwal() {
        for (let k in dataKategori) {
            if (dataKategori[k].includes(vaksinAktif)) {
                document.getElementById("kategoriVaksin").value = k;
                renderKategori(k);
            }
        }
    }

    setKategoriAwal();

    document.getElementById("kategoriVaksin").addEventListener("change", function() {
        renderKategori(this.value);
    });

    // ========================
    //  CEK WAKTU VAKSINASI
    // ========================
    function cekWaktu(vaksin) {
        const minBulan = jadwalUsia[vaksin].min;
        const maxBulan = jadwalUsia[vaksin].max;

        const tglLahir = new Date("<?= $im['tanggal_lahir'] ?>");
        const tglVaksinInput = document.querySelector('input[name="tanggal_vaksin"]');

        tglVaksinInput.removeEventListener("change", hitungKet);
        tglVaksinInput.addEventListener("change", hitungKet);

        function hitungKet() {
            const tglVaksin = new Date(tglVaksinInput.value);
            if (!tglVaksinInput.value) return;

            let tglMin = new Date(tglLahir);
            tglMin.setMonth(tglMin.getMonth() + minBulan);

            let tglMax = new Date(tglLahir);
            tglMax.setMonth(tglMax.getMonth() + maxBulan);

            let ket = "";
            if (tglVaksin < tglMin) {
                ket = "Terlalu Dini (Ideal: " + tglMin.toISOString().split('T')[0] +
                    " - " + tglMax.toISOString().split('T')[0] + ")";
            } else if (tglVaksin > tglMax) {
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
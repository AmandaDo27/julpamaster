<?php
include 'auth_check.php';
include 'config.php';

// === UBAH STATUS ===
if (isset($_GET['ubah'])) {
    $email = urldecode($_GET['ubah']);
    $email_safe = mysqli_real_escape_string($conn, $email);

    $result = mysqli_query($conn, "SELECT status FROM login WHERE email='$email_safe'");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $newStatus = ($row['status'] == 1) ? 0 : 1;
        mysqli_query($conn, "UPDATE login SET status='$newStatus' WHERE email='$email_safe'");
    }

    // 🔁 Setelah ubah, langsung logout
    header("Location: logout.php");
    exit;
}

// === HAPUS AKUN ===
if (isset($_GET['hapus'])) {
    $email = urldecode($_GET['hapus']);
    $email_safe = mysqli_real_escape_string($conn, $email);
    mysqli_query($conn, "DELETE FROM login WHERE email='$email_safe'");

    // 🔁 Setelah hapus, langsung logout
    header("Location: logout.php");
    exit;
}

// === AMBIL SEMUA DATA ===
$query = mysqli_query($conn, "SELECT email, status FROM login");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>List Akun Terdaftar</title>
  <link href="css/output.css" rel="stylesheet">
</head>
<body class="bg-white min-h-screen px-10 py-10 font-inter">

  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">List Akun Terdaftar</h2>
  </div>

  <!-- Tabel -->
  <div class="bg-[#E9FAFA] p-6 rounded-2xl shadow-sm">
    <table class="w-full border-collapse text-sm">
      <thead>
        <tr class="text-center border-b border-gray-400">
          <th class="py-2 px-2 border-r border-gray-400 w-8">No</th>
          <th class="py-2 px-2 border-r border-gray-400">Email</th>
          <th class="py-2 px-2 border-r border-gray-400">Status</th>
          <th class="py-2 px-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($query) > 0) {
          while ($row = mysqli_fetch_assoc($query)) {
            $statusText = ($row['status'] == 1) ? 'Admin' : 'Pengguna';
            $email = htmlspecialchars($row['email']);
            $email_url = urlencode($row['email']);

            echo "<tr class='border-b border-gray-300 hover:bg-white/50'>";
            echo "<td class='py-2 px-2 text-center border-r border-gray-300'>{$no}</td>";
            echo "<td class='py-2 px-2 border-r border-gray-300'>{$email}</td>";
            echo "<td class='py-2 px-2 border-r border-gray-300 text-center'>{$statusText}</td>";
            echo "<td class='py-2 px-2 text-center'>";

            // Hanya tampilkan tombol jika bukan admin utama
            if ($email !== 'admin1234@gmail.com') {
              echo "<a href='?ubah={$email_url}' class='text-blue-500 hover:underline mr-2' onclick=\"return confirm('Ubah status akun ini?');\">Ubah</a>";
              echo "<a href='?hapus={$email_url}' class='text-red-500 hover:underline' onclick=\"return confirm('Yakin ingin menghapus akun ini?');\">Hapus</a>";
            } else {
              echo "<span class='text-gray-400'>Tidak dapat diubah</span>";
            }

            echo "</td></tr>";
            $no++;
          }
        } else {
          echo "<tr><td colspan='4' class='py-4 text-center text-gray-500'>Belum ada data akun terdaftar.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Tombol Kembali -->
  <button 
    onclick="history.back()" 
    class="fixed bottom-6 right-6 bg-red-500 hover:bg-red-600 text-white font-semibold px-5 py-2 rounded-full shadow-lg transition">
    Kembali
  </button>

</body>
</html>

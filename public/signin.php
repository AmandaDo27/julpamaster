<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // cek apakah email sudah digunakan
        $check = mysqli_query($conn, "SELECT * FROM login WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email sudah terdaftar.";
        } else {
            $sql = "INSERT INTO login (email, password, status) VALUES ('$email', '$passwordHash', 0)";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar</title>
  <link href="css/output.css" rel="stylesheet">
</head>
<body class="bg-white flex items-center justify-center min-h-screen">
  <div class="w-full max-w-md px-8 py-10">
    <!-- Judul -->
    <h2 class="text-lg font-semibold mb-4">Daftar Sebagai Kader</h2>

    <!-- Pesan error -->
    <?php if (!empty($error)): ?>
      <p class="text-red-500 text-sm mb-3"><?= $error ?></p>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" class="space-y-6">
      <!-- Input Email -->
      <div>
        <div class="flex items-center bg-white border border-gray-200 rounded-lg shadow-sm p-3">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l9 6 9-6m-18 0a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z" />
          </svg>
          <input type="email" name="email" placeholder="Email" required class="w-full focus:outline-none">
        </div>
      </div>

      <!-- Input Password -->
      <div>
        <div class="flex items-center bg-white border border-gray-200 rounded-lg shadow-sm p-3">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c.828 0 1.5.672 1.5 1.5S12.828 14 12 14s-1.5-.672-1.5-1.5S11.172 11 12 11zM6 8V6a6 6 0 1112 0v2M5 8h14v10a2 2 0 01-2 2H7a2 2 0 01-2-2V8z" />
          </svg>
          <input type="password" name="password" placeholder="Password" minlength="6" required class="w-full focus:outline-none">
        </div>
      </div>

      <!-- Tombol Daftar -->
      <div class="mt-8">
        <button type="submit" class="w-full bg-teal-400 text-white font-semibold py-3 rounded-lg hover:bg-teal-500 transition">
          DAFTAR
        </button>
      </div>

      <!-- Footer -->
      <p class="text-sm mt-4 text-center text-gray-500">
        Sudah Punya Akun? <a href="login.php" class="font-semibold text-black hover:underline">Masuk</a>
      </p>
    </form>
  </div>
</body>
</html>

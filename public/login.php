<?php
session_start();
include 'config.php';

// Jika user sudah login, langsung arahkan sesuai status
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['status'] == 1) {
        header("Location: rekammedis.php");
    } else {
        header("Location: scan.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM login WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user;
        $_SESSION["last_activity"] = time();

        if ($user["status"] == 1) {
            header("Location: rekammedis.php");
        } else {
            header("Location: scan.php");
        }
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="css/output.css" rel="stylesheet">
    <script>
    window.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const hasExpired = params.has('expired');
        const referrer = document.referrer;

        if (hasExpired) {
            if (referrer === '') {
                // 👇 Jika dibuka langsung (tab baru), hapus parameter dan reload tanpa alert
                window.history.replaceState({}, document.title, "login.php");
            } else {
                // 👇 Jika datang dari redirect (auth_check), tampilkan alert
                alert("Sesi Anda telah berakhir. Silakan login kembali.");
            }
        }
    });
    </script>
</head>

<body class="bg-white flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md px-8 py-10">

        <!-- Judul -->
        <h2 class="text-lg font-semibold mb-4">Masukkan Email</h2>

        <!-- Error -->
        <?php if (!empty($error)): ?>
        <p class="text-red-500 text-sm mb-4 text-center"><?= $error ?></p>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" class="space-y-6">
            <!-- Input Email -->
            <div>
                <div class="flex items-center bg-white border border-gray-200 rounded-lg shadow-sm p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 mr-3" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 8l9 6 9-6m-18 0a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z" />
                    </svg>
                    <input type="email" name="email" placeholder="Email" required class="w-full focus:outline-none">
                </div>
            </div>

            <!-- Input Password -->
            <div>
                <div class="flex items-center bg-white border border-gray-200 rounded-lg shadow-sm p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 mr-3" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 11c.828 0 1.5.672 1.5 1.5S12.828 14 12 14s-1.5-.672-1.5-1.5S11.172 11 12 11zM6 8V6a6 6 0 1112 0v2M5 8h14v10a2 2 0 01-2 2H7a2 2 0 01-2-2V8z" />
                    </svg>
                    <input type="password" name="password" placeholder="Password" required
                        class="w-full focus:outline-none">
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-center mt-8">
                <button type="submit"
                    class="w-full bg-teal-400 text-white font-semibold py-3 rounded-lg hover:bg-teal-500 transition">
                    MASUK
                </button>
            </div>

            <!-- Footer -->
            <p class="text-center text-sm text-gray-500 mt-6">
                Belum Punya Akun?
                <a href="signin.php" class="text-black font-medium hover:underline">Daftar</a>
            </p>
        </form>
    </div>
</body>

</html>
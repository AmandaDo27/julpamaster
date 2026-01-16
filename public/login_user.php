<?php
session_start();
include 'config.php';

$error = "";

if (isset($_POST['login'])) {

    $nokartu = trim($_POST['nokartu']);

    if ($nokartu == "") {
        $error = "ID tidak boleh kosong";
    } else {

        $stmt = $conn->prepare(
            "SELECT nokartu FROM data_anak WHERE nokartu = ?"
        );
        $stmt->bind_param("s", $nokartu);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['nokartu'] = $nokartu;
            header("Location: data_anak_user.php");
            exit;
        } else {
            $error = "ID salah atau belum terdaftar";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Pasien</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind / CSS kamu -->
    <link href="css/output.css" rel="stylesheet">

    <style>
    body {
        background: #ffffff;
        font-family: 'Inter', sans-serif;
    }

    .header {
        background: #5FE3D6;
        padding: 20px;
        text-align: center;
        font-weight: 800;
        font-size: 24px;
        color: #000;
    }

    .login-box {
        max-width: 400px;
        margin: 80px auto;
        text-align: center;
    }

    .input-box {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .input-box input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 16px;
    }

    .btn-login {
        margin-top: 30px;
        background: #5FE3D6;
        border: none;
        padding: 10px 40px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .error {
        color: red;
        margin-top: 15px;
        font-size: 14px;
    }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">LOGIN PASIEN</div>

    <!-- FORM -->
    <div class="login-box">

        <form method="POST">

            <p class="mb-3 font-semibold">Masukkan No ID</p>

            <div class="input-box">
                🔒
                <input type="text" name="nokartu" placeholder="No ID" autofocus required>
            </div>

            <?php if ($error != "") : ?>
            <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <button type="submit" name="login" class="btn-login">
                MASUK
            </button>

        </form>
    </div>

</body>

</html>
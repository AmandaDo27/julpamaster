<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Buku Kesehatan Anak</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #ffffff;
    }

    .header {
        background: #6ee7e0;
        padding: 20px;
        text-align: center;
        font-weight: bold;
        font-size: 20px;
    }

    .container {
        text-align: center;
        margin-top: 120px;
    }

    .btn {
        padding: 15px 40px;
        margin: 10px;
        border-radius: 8px;
        border: 1px solid #999;
        cursor: pointer;
        font-size: 14px;
    }

    .btn:active {
        background: #2dd4bf;
        color: #fff;
    }

    .btn-admin {
        background: #fff;
    }

    .btn-user {
        background: #fff;
    }
    </style>
</head>

<body>

    <div class="header">
        BUKU KESEHATAN ANAK
    </div>

    <div class="container">
        <h3>Login Sebagai?</h3>

        <a href="login.php">
            <button class="btn btn-admin">ADMIN</button>
        </a>

        <a href="login_user.php">
            <button class="btn btn-user">USER / PASIEN</button>
        </a>
    </div>

</body>

</html>
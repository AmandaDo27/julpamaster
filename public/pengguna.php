<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['status'] != 0) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pengguna</title>
  <link href="css/output.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen">
  <h1 class="text-2xl font-bold mb-4">Selamat datang, <?= $_SESSION['user']['email'] ?>!</h1>
  <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
</body>
</html>

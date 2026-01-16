<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "data_ka";

$conn = new mysqli($host, $user, $pass, $db);

if (!$conn) {
    die(json_encode(['status' => 'error', 'message' => 'Koneksi gagal: ' . mysqli_connect_error()]));
}
?>
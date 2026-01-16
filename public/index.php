<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['status'] == 1) {
        header("Location: admin.php");
    } else {
        header("Location: pengguna.php");
    }
} else {
    header("Location: choose_login.php");
}
exit;
?>
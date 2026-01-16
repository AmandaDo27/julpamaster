<?php
session_start();

if (!isset($_SESSION['nokartu'])) {
    header("Location: login_user.php");
    exit;
}
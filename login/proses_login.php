<?php
session_start();

// User dummy
$valid_user = "admin";
$valid_pass = "12345";

// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Cek apakah cocok
if ($username === $valid_user && $password === $valid_pass) {
    $_SESSION['login'] = true;
    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: index.php?error=1");
    exit;
}
?>

<?php
session_start();

// Arahkan langsung ke dashboard jika sudah login
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: login.php");
    exit;
}

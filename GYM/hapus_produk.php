<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM produk WHERE id = '$id'");
echo "<script>alert('Produk dihapus'); window.location='etalase_produk.php';</script>";

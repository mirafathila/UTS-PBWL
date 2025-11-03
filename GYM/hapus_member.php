<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM members WHERE id='$id'");

if ($hapus) {
    echo "<script>alert('Data member dihapus'); window.location='kelola_member.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='kelola_member.php';</script>";
}
?>

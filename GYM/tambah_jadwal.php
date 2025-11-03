<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hari = $_POST['hari'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $jenis = $_POST['jenis_latihan'];

    mysqli_query($koneksi, "INSERT INTO jadwal (hari, jam_mulai, jam_selesai, jenis_latihan) 
        VALUES ('$hari','$mulai','$selesai','$jenis')");

    echo "<script>alert('Jadwal ditambahkan'); window.location='jadwal_latihan.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-success mb-4">Tambah Jadwal Latihan</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Hari</label>
            <select name="hari" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option>Senin</option><option>Selasa</option><option>Rabu</option>
                <option>Kamis</option><option>Jumat</option><option>Sabtu</option><option>Minggu</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Latihan</label>
            <input type="text" name="jenis_latihan" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Simpan</button>
        <a href="jadwal_latihan.php" class="btn btn-secondary mt-2 w-100">← Kembali</a>
    </form>
</div>
</body>
</html>

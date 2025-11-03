<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

// ambil data laporan
$laporan = mysqli_query($koneksi, "SELECT * FROM laporan_keuangan ORDER BY tanggal DESC");

// hitung total
$total_masuk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM laporan_keuangan WHERE jenis='pemasukan'"))['total'];
$total_keluar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM laporan_keuangan WHERE jenis='pengeluaran'"))['total'];
$saldo = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-primary mb-4">Laporan Keuangan GYM</h3>

    <a href="tambah_laporan.php" class="btn btn-success mb-3">+ Tambah Transaksi</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($laporan)) { ?>
            <tr>
                <td><?= $row['tanggal'] ?></td>
                <td><?= ucfirst($row['jenis']) ?></td>
                <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                <td><?= $row['keterangan'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="alert alert-info">
        <strong>Total Pemasukan:</strong> Rp <?= number_format($total_masuk, 0, ',', '.') ?><br>
        <strong>Total Pengeluaran:</strong> Rp <?= number_format($total_keluar, 0, ',', '.') ?><br>
        <strong>Saldo Akhir:</strong> Rp <?= number_format($saldo, 0, ',', '.') ?>
    </div>

    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">← Kembali</a>
</div>
</body>
</html>

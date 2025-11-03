<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

$jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Latihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-info mb-4">Jadwal Latihan Member</h3>


    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Hari</th>
                <th>Jam</th>
                <th>Jenis Latihan</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($j = mysqli_fetch_assoc($jadwal)) { ?>
            <tr>
                <td><?= $j['hari'] ?></td>
                <td><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?></td>
                <td><?= $j['jenis_latihan'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary w-100">← Kembali</a>
</div>
</body>
</html>

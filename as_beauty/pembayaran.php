<?php
session_start();
include 'config.php';

$id_user = $_SESSION['id_user'];

// Ambil data pemesanan dan pembayaran
$query = $koneksi->query("
    SELECT p.id_pemesanan, p.Harga, b.`Status Pembayaran`
    FROM pemesanan p
    JOIN pembayaran b ON p.id_pemesanan = b.id_pemesanan
    WHERE p.id_user = '$id_user'
    ORDER BY p.id_pemesanan DESC
    LIMIT 1
");
$data = $query->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran | AS BEAUTY</title>
    <style>
        body {
            background-color: #ffe6f0;
            font-family: Arial;
        }
        .card {
            width: 400px;
            margin: 50px auto;
            background: #ffc0cb;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 10px pink;
            text-align: center;
        }
        h2 {
            color: #fff;
        }
        .info {
            background-color: #fff0f5;
            padding: 15px;
            border-radius: 10px;
            color: #a62c79;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Detail Pembayaran</h2>
    <?php if ($data) { ?>
        <div class="info">
            <p><strong>ID Pemesanan:</strong> <?= $data['id_pemesanan'] ?></p>
            <p><strong>Harga:</strong> Rp <?= number_format($data['Harga'], 0, ',', '.') ?></p>
            <p><strong>Status:</strong> <?= $data['Status Pembayaran'] ?></p>
        </div>
    <?php } else { ?>
        <p class="info">Belum ada data pemesanan.</p>
    <?php } ?>
</div>

</body>
</html>

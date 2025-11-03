<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard GYM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <div class="text-center mb-4">
        <h3 class="text-primary">Dashboard <?= ucfirst($role); ?></h3>
        <p>Selamat datang, <strong><?= $nama; ?></strong></p>
    </div>

    <div class="row g-3">

        <?php if ($role == 'admin') { ?>
            <div class="col-12">
                <a href="members/kelola_member.php" class="btn btn-outline-primary w-100">Kelola Member</a>
            </div>
            <div class="col-12">
                <a href="checkin/checkin_harian.php" class="btn btn-outline-primary w-100">Check-in Harian</a>
            </div>
            <div class="col-12">
                <a href="produk/etalase_produk.php" class="btn btn-outline-primary w-100">Etalase Produk</a>
            </div>
            <div class="col-12">
                <a href="keuangan/laporan_keuangan.php" class="btn btn-outline-primary w-100">Laporan Keuangan</a>
            </div>
            <div class="col-12">
                <a href="jadwal/jadwal_latihan.php" class="btn btn-outline-primary w-100">Jadwal Latihan</a>
            </div>
            <div class="col-12">
                <a href="kartu/kartu_anggota.php" class="btn btn-outline-primary w-100">Kartu Anggota</a>
            </div>

        <?php } elseif ($role == 'pelanggan') { ?>
            <div class="col-12">
                <a href="jadwal/jadwal_latihan.php" class="btn btn-outline-success w-100">Lihat Jadwal Latihan</a>
            </div>
            <div class="col-12">
                <a href="booking/booking_kelas.php" class="btn btn-outline-success w-100">Booking Kelas</a>
            </div>
            <div class="col-12">
                <a href="kartu/kartu_anggota.php" class="btn btn-outline-success w-100">Kartu Anggota</a>
            </div>

        <?php } elseif ($role == 'instruktur') { ?>
            <div class="col-12">
                <a href="kartu/lihat_kartu_anggota.php" class="btn btn-outline-warning w-100">Lihat Kartu Anggota Pelanggan</a>
            </div>
        <?php } ?>

        <div class="col-12">
            <a href="logout.php" class="btn btn-danger w-100">Logout</a>
        </div>
    </div>
</div>

</body>
</html>

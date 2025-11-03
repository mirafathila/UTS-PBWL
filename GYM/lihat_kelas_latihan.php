<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'instruktur') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

// Ambil semua jadwal
$jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), jam_mulai");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal & Booking Latihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-warning mb-4">Jadwal Latihan & Booking Pelanggan</h3>

    <?php while ($j = mysqli_fetch_assoc($jadwal)) { ?>
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">
                <?= $j['hari']; ?>, <?= date('H:i', strtotime($j['jam_mulai'])); ?> - <?= date('H:i', strtotime($j['jam_selesai'])); ?>
            </h5>
            <p class="card-text"><strong>Jenis Latihan:</strong> <?= $j['jenis_latihan']; ?></p>

            <h6 class="mt-3">Pelanggan Terdaftar:</h6>
            <ul class="list-group">
                <?php
                $jadwal_id = $j['id'];
                $booking = mysqli_query($koneksi, "
                    SELECT u.nama, b.tanggal 
                    FROM booking b
                    JOIN users u ON b.user_id = u.id
                    WHERE b.jadwal_id = '$jadwal_id'
                    ORDER BY b.tanggal ASC
                ");

                if (mysqli_num_rows($booking) > 0) {
                    while ($b = mysqli_fetch_assoc($booking)) {
                        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                                {$b['nama']}
                                <span class='badge bg-primary'>{$b['tanggal']}</span>
                              </li>";
                    }
                } else {
                    echo "<li class='list-group-item text-muted'>Belum ada yang booking</li>";
                }
                ?>
            </ul>
        </div>
    </div>
    <?php } ?>

    <a href="dashboard.php" class="btn btn-secondary w-100 mt-3">← Kembali ke Dashboard</a>
</div>
</body>
</html>

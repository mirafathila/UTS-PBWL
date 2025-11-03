<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

// ambil data member
$members = mysqli_query($koneksi, "
    SELECT m.id, u.nama FROM members m
    JOIN users u ON m.user_id = u.id
");

// proses tambah checkin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $tanggal = date('Y-m-d');
    $masuk = $_POST['waktu_masuk'];
    $keluar = $_POST['waktu_keluar'];

    $simpan = mysqli_query($koneksi, "
        INSERT INTO checkin (member_id, tanggal, waktu_masuk, waktu_keluar)
        VALUES ('$member_id', '$tanggal', '$masuk', '$keluar')
    ");
    echo "<script>alert('Check-in berhasil'); window.location='checkin_harian.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Check-in Harian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-success mb-4">Check-in Harian Member</h3>

    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label>Pilih Member</label>
            <select name="member_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php while ($m = mysqli_fetch_assoc($members)) { ?>
                    <option value="<?= $m['id'] ?>"><?= $m['nama'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Waktu Masuk</label>
            <input type="time" name="waktu_masuk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Waktu Keluar</label>
            <input type="time" name="waktu_keluar" class="form-control" required>
        </div>
        <button class="btn btn-success w-100">Simpan Check-in</button>
    </form>

    <a href="dashboard.php" class="btn btn-secondary w-100">← Kembali ke Dashboard</a>
</div>
</body>
</html>

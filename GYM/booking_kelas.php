<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

$id_user = $_SESSION['id'];

$jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jadwal_id = $_POST['jadwal_id'];
    $tanggal = $_POST['tanggal'];

    mysqli_query($koneksi, "INSERT INTO booking (user_id, jadwal_id, tanggal)
                            VALUES ('$id_user','$jadwal_id','$tanggal')");

    echo "<script>alert('Kelas berhasil dibooking');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-success mb-4">Booking Kelas Latihan</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pilih Jadwal</label>
            <select name="jadwal_id" class="form-control" required>
                <?php while ($j = mysqli_fetch_assoc($jadwal)) { ?>
                    <option value="<?= $j['id'] ?>">
                        <?= $j['hari'] ?>, <?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?> (<?= $j['jenis_latihan'] ?>)
                    </option>
                <?php } ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success w-100">Booking</button>
        <a href="dashboard.php" class="btn btn-secondary mt-2 w-100">← Kembali</a>
    </form>
</div>
</body>
</html>

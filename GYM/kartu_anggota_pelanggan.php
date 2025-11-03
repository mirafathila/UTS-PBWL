<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: auth/login.php");
    exit;
}
include 'config/koneksi.php';

$id_user = $_SESSION['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT m.nomor_kartu, m.status, u.nama, u.email
    FROM members m
    JOIN users u ON m.user_id = u.id
    WHERE u.id = '$id_user'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h3 class="text-center text-primary mb-4">Kartu Anggota Saya</h3>

    <?php if ($data) { ?>
    <div class="card shadow mx-auto" style="max-width: 400px;">
        <div class="card-body text-center">
            <h5><?= $data['nama']; ?></h5>
            <p><?= $data['email']; ?></p>
            <p><strong>No Kartu:</strong> <?= $data['nomor_kartu']; ?></p>
            <span class="badge bg-<?= $data['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                <?= ucfirst($data['status']); ?>
            </span>
        </div>
    </div>
    <?php } else { ?>
    <div class="alert alert-warning text-center">
        Data kartu anggota tidak ditemukan.
    </div>
    <?php } ?>

    <a href="dashboard.php" class="btn btn-secondary w-100 mt-4">← Kembali</a>
</div>
</body>
</html>

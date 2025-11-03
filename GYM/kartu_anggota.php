<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

$data = mysqli_query($koneksi, "
    SELECT m.nomor_kartu, m.status, u.nama, u.email
    FROM members m
    JOIN users u ON m.user_id = u.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="text-center text-info mb-4">Kartu Anggota</h3>

    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5><?= $row['nama'] ?></h5>
                    <p><?= $row['email'] ?></p>
                    <p><strong>No Kartu:</strong> <?= $row['nomor_kartu'] ?></p>
                    <span class="badge bg-<?= $row['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <a href="dashboard.php" class="btn btn-secondary w-100 mt-3">← Kembali</a>
</div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT members.*, users.nama, users.email 
    FROM members 
    JOIN users ON members.user_id = users.id 
    WHERE members.id = '$id'
"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor_kartu = $_POST['nomor_kartu'];
    $status = $_POST['status'];

    $update = mysqli_query($koneksi, "
        UPDATE members SET nomor_kartu='$nomor_kartu', status='$status' WHERE id='$id'
    ");

    if ($update) {
        echo "<script>alert('Data member diperbarui'); window.location='kelola_member.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h3 class="text-center text-warning mb-4">Edit Member GYM</h3>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" value="<?= $data['nama']; ?> (<?= $data['email']; ?>)" disabled />
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Kartu</label>
            <input type="text" name="nomor_kartu" class="form-control" value="<?= $data['nomor_kartu']; ?>" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="aktif" <?= $data['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $data['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning w-100">Perbarui</button>
        <a href="kelola_member.php" class="btn btn-secondary mt-2 w-100">← Kembali</a>
    </form>
</div>

</body>
</html>

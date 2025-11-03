<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// Ambil daftar user dengan role 'pelanggan'
$users = mysqli_query($koneksi, "SELECT * FROM users WHERE role = 'pelanggan'");

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $nomor_kartu = $_POST['nomor_kartu'];
    $status = $_POST['status'];

    $insert = mysqli_query($koneksi, "INSERT INTO members (user_id, nomor_kartu, status) VALUES ('$user_id', '$nomor_kartu', '$status')");

    if ($insert) {
        echo "<script>alert('Member berhasil ditambahkan'); window.location='kelola_member.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan member');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Member</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h3 class="text-center text-success mb-4">Tambah Member GYM</h3>

    <form method="POST">
        <div class="mb-3">
            <label for="user_id" class="form-label">Pilih Pelanggan</label>
            <select name="user_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php while ($user = mysqli_fetch_assoc($users)) { ?>
                    <option value="<?= $user['id']; ?>"><?= $user['nama']; ?> (<?= $user['email']; ?>)</option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Kartu</label>
            <input type="text" name="nomor_kartu" class="form-control" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100">Simpan</button>
        <a href="kelola_member.php" class="btn btn-secondary mt-2 w-100">← Kembali</a>
    </form>
</div>

</body>
</html>

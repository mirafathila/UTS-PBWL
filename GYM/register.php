<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah terdaftar'); window.location='register.php';</script>";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')");
        if ($query) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Registrasi gagal.'); window.location='register.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi GYM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-4 text-primary">Daftar Akun GYM</h3>
        <form method="POST">
            <div class="form-group mb-3">
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required />
            </div>
            <div class="form-group mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required />
            </div>
            <div class="form-group mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required />
            </div>
            <div class="form-group mb-3">
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Peran --</option>
                    <option value="pelanggan">Pelanggan</option>
                    <option value="instruktur">Instruktur</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success w-100">DAFTAR</button>
            <a href="login.php" class="d-block text-center text-decoration-none text-secondary mt-2">Sudah punya akun? Login</a>
        </form>
    </div>
</div>

</body>
</html>

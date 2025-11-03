<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

// Pastikan path koneksi benar
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login GYM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-4 text-primary">SISTEM GYM</h3>

        <!-- Notifikasi jika ada error login -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="form-group mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required/>
            </div>
            <div class="form-group mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required/>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-2">LOGIN</button>
            <a href="register.php" class="d-block text-center text-decoration-none text-secondary">Belum punya akun? Daftar</a>
        </form>
    </div>
</div>

</body>
</html>

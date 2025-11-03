<?php
session_start();
$conn = new mysqli("localhost", "root", "", "as_beauty");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header("Location: dashboard.php");
    exit;
} else {
    echo "<script>
        alert('Username atau password salah!');
        window.location.href = 'index.php';
    </script>";
}

$conn->close();
?>

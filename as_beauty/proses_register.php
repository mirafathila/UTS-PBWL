<?php
// koneksi ke database
$conn = new mysqli("localhost", "root", "", "as_beauty");

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
$role = 'pelanggan'; // default role

// cek apakah username sudah ada
$cek = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($cek);

if ($result->num_rows > 0) {
    // jika username sudah terdaftar
    echo "<script>
        alert('Username sudah terdaftar. Silakan login.');
        window.location.href = 'index.php';
    </script>";
} else {
    // simpan data baru
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('Registrasi berhasil. Silakan login!');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

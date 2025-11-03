<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "as_beauty"; // Pastikan nama database benar

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "as_beauty";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

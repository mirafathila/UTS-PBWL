<?php
$koneksi = new mysqli("localhost", "root", "", "as_beauty");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>

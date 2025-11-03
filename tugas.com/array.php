<?php
//Array bulan dalam 1 tahun
$bulan = array(
    "Januari", "Februari", "Maret", "April",
    "Mei", "Juni", "Juli", "Agustus",
    "September", "Oktober", "November", "Desember"
);

	echo $bulan[4];
	echo "<br/>";

//Array hari dalam 1 minggu
$hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");

	echo $hari[0];
	echo "<br/>";
	
// Daftar bulan dengan 31 hari
$bulan_31_hari = array(
    "Januari", "Maret", "Mei", "Juli", "Agustus", "Oktober", "Desember"
);

echo "Bulan-bulan yang memiliki 31 hari:\n";
echo "<ul>";
foreach ($bulan_31_hari as $nama_bulan) {
    echo "<li>$nama_bulan</li>";
}
echo "</ul>";
?>
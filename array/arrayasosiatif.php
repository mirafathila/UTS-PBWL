<?php

// membuat array asosiatif
$artikel = [
    "judul"   => "Belajar Pemograman PHP",
	"penulis" => "pejuangrupiah",
	"view"    => 128
];

// mencetak isi array asosiatif
echo "<h2>".$artikel["judul"]."</h2>";
echo "<p>oleh: ".$artikel["penulis"]."</p>";
echo "<p>view: ".$artikel["view"]."</p>";

?>
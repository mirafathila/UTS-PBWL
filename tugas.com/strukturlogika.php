<?php
// Input nilai
$nilai = 90;

// Logika pengkategorian
if ($nilai > 90) {
    echo "Baik Sekali";
} elseif ($nilai > 75) {
    echo "Baik";
} elseif ($nilai > 65) {
    echo "Kurang Baik";
} elseif ($nilai > 50) {
    echo "Cukup";
} elseif ($nilai <= 49) {
    echo "Gagal";
} else {
    echo "Nilai tidak valid";
}
?>
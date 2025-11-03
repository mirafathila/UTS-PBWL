<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $nama_perawatan = $_POST['nama_perawatan'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $harga = $_POST['harga'];

    $stmt = $conn->prepare("INSERT INTO pemesanan (id_user, nama_lengkap, nama_perawatan, tanggal, jam, harga) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssi", $id_user, $nama_lengkap, $nama_perawatan, $tanggal, $jam, $harga);

    if ($stmt->execute()) {
        $message = "✨ Pemesanan berhasil! Kami tunggu kehadiran Anda di AS BEAUTY ✨";
    } else {
        $message = "❌ Gagal menyimpan data: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan | AS BEAUTY</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(to right, #ffe6f0, #ffc0cb);
            margin: 0;
            padding: 20px;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        h2 {
            text-align: center;
            color: #d63384;
            margin-bottom: 10px;
        }

        .intro {
            text-align: center;
            font-size: 18px;
            color: #a62c79;
            margin-bottom: 30px;
        }

        form {
            max-width: 500px;
            margin: auto;
            background-color: #fff0f5;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(255, 182, 193, 0.4);
        }

        label {
            display: block;
            margin-top: 15px;
            color: #a62c79;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #d63384;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            background-color: #ff69b4;
            color: white;
            border: none;
            border-radius: 10px;
            width: 100%;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #ff1493;
        }

        .message {
            text-align: center;
            margin-top: 15px;
            color: green;
            font-weight: bold;
        }

        .gallery {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .gallery img {
            width: 250px;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.3);
            transition: transform 0.3s ease;
        }

        .gallery img:hover {
            transform: scale(1.05);
        }

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .back-link a {
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }

    </style>
</head>
<body>

    <h2>Form Pemesanan Layanan Kecantikan</h2>
    <div class="intro">
        🌸 Wujudkan penampilan terbaikmu bersama AS BEAUTY!<br>
        Pilih layanan favorit, pilih waktu terbaikmu, dan rasakan pelayanan istimewa dari kami. 💅💇‍♀️
    </div>

    <form method="POST" action="">
        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" required>

        <label for="nama_perawatan">Nama Perawatan</label>
        <select name="nama_perawatan" id="perawatan" required>
            <option value="">-- Pilih Layanan --</option>
            <option value="Cuci Rambut">Cuci Rambut</option>
            <option value="Potong Rambut">Potong Rambut</option>
            <option value="Facial">Facial</option>
            <option value="Manicure Pedicure">Manicure Pedicure</option>
        </select>

        <label for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" required>

        <label for="jam">Jam</label>
        <input type="time" name="jam" required>

        <label for="harga">Harga</label>
        <input type="number" name="harga" id="harga" required min="10000">

        <button type="submit">💖 Pesan Sekarang</button>

        <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>
    </form>

    <div class="gallery">
        <img src="img/salon1.jpg" alt="Perawatan Rambut">
        <img src="img/salon2.jpg" alt="Facial Spa">
        <img src="img/salon3.jpg" alt="Manicure Pedicure">
    </div>

    <div class="back-link">
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>

    <script>
        // Otomatis isi harga sesuai layanan
        document.getElementById("perawatan").addEventListener("change", function() {
            const harga = {
                "Cuci Rambut": 25000,
                "Potong Rambut": 30000,
                "Facial": 50000,
                "Manicure Pedicure": 40000
            };
            const selected = this.value;
            document.getElementById("harga").value = harga[selected] || "";
        });
    </script>

</body>
</html>

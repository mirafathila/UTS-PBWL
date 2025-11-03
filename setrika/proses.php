<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pesanan Tersimpan</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #ffeaa7, #a29bfe);
      margin: 0;
      padding: 0;
    }

    .container {
      background-color: #ffffff;
      width: 500px;
      margin: 80px auto;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.15);
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      color: #d63031;
      margin-bottom: 25px;
      font-size: 24px;
      text-shadow: 1px 1px #fab1a0;
    }

    .result {
      padding: 15px 0;
    }

    .result p {
      font-size: 17px;
      color: #2d3436;
      margin-bottom: 12px;
      background-color: #fdf1e0;
      padding: 10px 15px;
      border-left: 6px solid #fdcb6e;
      border-radius: 8px;
    }

    .result p strong {
      color: #d35400;
    }

    .back-link {
      text-align: center;
      margin-top: 25px;
    }

    .back-link a {
      background-color: #0984e3;
      color: white;
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s ease;
      display: inline-block;
      margin: 5px;
    }

    .back-link a:hover {
      background-color: #74b9ff;
    }

    footer {
      text-align: center;
      font-size: 13px;
      color: #636e72;
      margin-top: 40px;
    }

    .icon {
      margin-right: 8px;
    }
  </style>
</head>
<body>

<div class="container">
<?php
$conn = new mysqli("localhost", "root", "", "setrika");

if ($conn->connect_error) {
  die("<p style='color:red'>Koneksi gagal: " . $conn->connect_error . "</p>");
}

$nama = $_POST['nama'];
$paket = $_POST['paket'];
$berat = $_POST['berat'];

switch ($paket) {
  case 'A': $harga_per_kg = 4000; break;
  case 'B': $harga_per_kg = 6000; break;
  case 'C': $harga_per_kg = 8000; break;
  case 'D': $harga_per_kg = 7000; break;
  default: $harga_per_kg = 0;
}

$total = $berat + $harga_per_kg;

$stmt = $conn->prepare("INSERT INTO pesanan (nama, paket, berat, harga) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssdi", $nama, $paket, $berat, $total);
$stmt->execute();
?>

  <h2>✅ Data Pesanan Berhasil Disimpan</h2>
  <div class="result">
    <p><strong>🧑 Nama Pelanggan:</strong> <?php echo htmlspecialchars($nama); ?></p>
    <p><strong>📦 Paket:</strong> <?php echo htmlspecialchars($paket); ?></p>
    <p><strong>⚖️ Berat:</strong> <?php echo number_format($berat, 1); ?> kg</p>
    <p><strong>💰 Total Harga:</strong> Rp <?php echo number_format($total, 0, ',', '.'); ?></p>
  </div>

  <!-- Tombol navigasi -->
  <div class="back-link">
    <a href="index.php">← Kembali ke Form</a>
    <a href="data.php">📊 Lihat Semua Data</a>
  </div>
</div>

<footer>© 2025 | Layanan Setrikaan Ceria Pak Budi</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Semua Pemesan</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #ffeaa7, #a29bfe);
      margin: 0;
      padding: 0;
    }

    .container {
      background-color: #ffffff;
      width: 90%;
      max-width: 900px;
      margin: 50px auto;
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

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px;
      border: 1px solid #dfe6e9;
      text-align: center;
      font-size: 16px;
    }

    th {
      background-color: #ffeaa7;
      color: #2d3436;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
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
  </style>
</head>
<body>

<div class="container">
  <h2>📋 Data Semua Pemesanan</h2>

  <?php
  $conn = new mysqli("localhost", "root", "", "setrika");

  if ($conn->connect_error) {
    die("<p style='color:red'>Koneksi gagal: " . $conn->connect_error . "</p>");
  }

  $sql = "SELECT * FROM pesanan ORDER BY id DESC";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>No</th>
              <th>Nama Pelanggan</th>
              <th>Paket</th>
              <th>Berat (kg)</th>
              <th>Total Harga (Rp)</th>
            </tr>";
    $no = 1;
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$no}</td>
              <td>" . htmlspecialchars($row["nama"]) . "</td>
              <td>" . htmlspecialchars($row["paket"]) . "</td>
              <td>" . number_format($row["berat"], 1) . "</td>
              <td>" . number_format($row["harga"], 0, ',', '.') . "</td>
            </tr>";
      $no++;
    }
    echo "</table>";
  } else {
    echo "<p>Tidak ada data pesanan.</p>";
  }

  $conn->close();
  ?>

  <div class="back-link">
    <a href="index.php">← Kembali ke Form</a>
  </div>
</div>

<footer>© 2025 | Layanan Setrikaan Ceria Pak Budi</footer>

</body>
</html>
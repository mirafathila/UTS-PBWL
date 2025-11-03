<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Setrikaan Pak Budi</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #ffeaa7, #74b9ff);
      margin: 0;
      padding: 0;
    }

    .container {
      background-color: #ffffff;
      width: 450px;
      margin: 80px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
    }

    .container:hover {
      transform: scale(1.01);
    }

    h2 {
      text-align: center;
      color: #d35400;
      margin-bottom: 25px;
      text-shadow: 1px 1px #ffdd99;
    }

    label {
      font-weight: bold;
      color: #2d3436;
      display: block;
      margin-bottom: 6px;
    }

    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 2px solid #fab1a0;
      border-radius: 10px;
      font-size: 15px;
      background-color: #fdfdfd;
      transition: 0.2s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus {
      border-color: #fdcb6e;
      background-color: #fff8e1;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #fd9644;
      color: white;
      border: none;
      font-size: 17px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #e67e22;
    }

    .back-link {
      text-align: center;
      margin-top: 15px;
    }

    .back-link a {
      background-color: #0984e3;
      color: white;
      padding: 10px 20px;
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
      color: #2d3436;
      margin-top: 30px;
      padding-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>🧺 Pemesanan Setrikaan Pak Budi</h2>
    <form action="proses.php" method="post">
      <label for="nama">Nama Pelanggan:</label>
      <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>

      <label for="paket">Paket:</label>
      <select name="paket" id="paket">
        <option value="A">Paket A - 4000/kg (Hemat)</option>
        <option value="B">Paket B - 6000/kg (Cepat)</option>
        <option value="C">Paket C - 8000/kg (Kilatan)</option>
        <option value="D">Paket D - 7000/kg (Super Bersih)</option>
      </select>

      <label for="berat">Berat (kg):</label>
      <input type="number" id="berat" name="berat" step="0.1" min="0.1" placeholder="Contoh: 3.5" required>

      <button type="submit">✅ Hitung & Simpan</button>
    </form>

    <!-- Tambahan tombol ke data.php -->
    <div class="back-link">
      <a href="data.php">📊 Lihat Semua Data Pelanggan</a>
    </div>
  </div>

  <footer>© 2025 | Layanan Setrikaan Ceria Pak Budi</footer>

</body>
</html>

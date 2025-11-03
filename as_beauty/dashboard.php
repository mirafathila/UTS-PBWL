<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | AS BEAUTY</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(to right, #ffe6f0, #ffc0cb);
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .navbar {
            background-color: #ff69b4;
            padding: 15px 0;
            display: flex;
            justify-content: center;
            gap: 30px;
            box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 10px;
            transition: background-color 0.3s ease;
        }

        .navbar a:hover {
            background-color: #ff1493;
        }

        .welcome {
            text-align: center;
            margin-top: 50px;
        }

        .welcome h1 {
            color: #d63384;
            font-size: 36px;
            text-shadow: 1px 1px 2px #fff;
        }

        .description {
            font-size: 18px;
            color: #a62c79;
            margin: 20px auto;
            max-width: 600px;
            background-color: #fff0f5;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(255, 182, 193, 0.3);
        }

        .img-box {
            text-align: center;
            margin-top: 30px;
        }

        .img-box img {
            width: 280px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.3);
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="pemesanan.php">Pemesanan</a>
        <a href="pembayaran.php">Pembayaran</a>
        <a href="info.php">Info</a>
        <a href="logout.php">Keluar</a>
    </div>

    <div class="welcome">
        <h1>Selamat Datang di AS BEAUTY!</h1>
        <div class="description">
            Salon As Beauty memberikan pelayanan yang memuaskan untuk Anda.<br>
            Kami siap membantu Anda tampil lebih percaya diri setiap hari! 💇‍♀️💅
        </div>
    </div>

    <div class="img-box">
        <img src="salon.jpg" alt="Salon Image">
    </div>

</body>
</html>

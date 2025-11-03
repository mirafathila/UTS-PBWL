<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | AS BEAUTY</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(to right, #ffe6f0, #ffc0cb);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        .brand {
            text-align: center;
            padding-top: 60px;
            font-size: 36px;
            font-weight: bold;
            color: #d63384;
            letter-spacing: 2px;
            text-shadow: 1px 1px 2px #fff;
        }
        .container {
            width: 320px;
            margin: 30px auto;
            padding: 25px;
            background: #fff0f5;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(255, 105, 180, 0.3);
        }
        h2 {
            text-align: center;
            color: #d63384;
            margin-bottom: 25px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ffb6c1;
            border-radius: 10px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #ff69b4;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #ff1493;
        }
        a {
            display: block;
            text-align: center;
            color: #d63384;
            margin-top: 15px;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="brand">AS BEAUTY</div>

    <div class="container">
        <h2>Login</h2>
        <form action="dashboard.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <a href="register.php">Belum punya akun? Daftar di sini</a>
    </div>

</body>
</html>

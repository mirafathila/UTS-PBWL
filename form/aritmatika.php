<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Aritmatika</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f8ff;
            padding: 30px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 350px;
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"], select, input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 15px;
            padding: 10px;
            background-color: #e6ffe6;
            color: #006600;
            font-weight: bold;
            text-align: center;
            border-radius: 6px;
        }
        .error {
            background-color: #ffe6e6;
            color: #cc0000;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Kalkulator Aritmatika</h2>
    <form method="POST">
        Bilangan 1: <input type="text" name="bil1"><br>
        Bilangan 2: <input type="text" name="bil2"><br>
        Operasi:
        <select name="operator">
            <option value="tambah">Penjumlahan (+)</option>
            <option value="kurang">Pengurangan (-)</option>
            <option value="kali">Perkalian (×)</option>
            <option value="bagi">Pembagian (/)</option>
            <option value="mod">Modulus (%)</option>
        </select><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if (isset($_POST["bil1"]) && isset($_POST["bil2"]) && isset($_POST["operator"])) {
        $bil1 = $_POST["bil1"];
        $bil2 = $_POST["bil2"];
        $op = $_POST["operator"];

        if (is_numeric($bil1) && is_numeric($bil2)) {
            switch ($op) {
                case "tambah":
                    $hasil = $bil1 + $bil2;
                    $tulisan = "Hasil Penjumlahan = $hasil";
                    break;
                case "kurang":
                    $hasil = $bil1 - $bil2;
                    $tulisan = "Hasil Pengurangan = $hasil";
                    break;
                case "kali":
                    $hasil = $bil1 * $bil2;
                    $tulisan = "Hasil Perkalian = $hasil";
                    break;
                case "bagi":
                    if ($bil2 == 0) {
                        $tulisan = "Tidak bisa membagi dengan nol.";
                        echo "<div class='result error'>$tulisan</div>";
                        return;
                    }
                    $hasil = $bil1 / $bil2;
                    $tulisan = "Hasil Pembagian = $hasil";
                    break;
                case "mod":
                    if ($bil2 == 0) {
                        $tulisan = "Tidak bisa modulus dengan nol.";
                        echo "<div class='result error'>$tulisan</div>";
                        return;
                    }
                    $hasil = $bil1 % $bil2;
                    $tulisan = "Hasil Modulus = $hasil";
                    break;
                default:
                    $tulisan = "Operator tidak dikenali.";
            }
            echo "<div class='result'>$tulisan</div>";
        } else {
            echo "<div class='result error'>Input harus berupa angka.</div>";
        }
    }
    ?>
</div>

</body>
</html>

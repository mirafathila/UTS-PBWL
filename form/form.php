<html>
<body>
<form action="" method="POST">
BILANGAN1 = <input type = "text" name="bil1">
BILANGAN2 = <input type = "text" name="bil2">
<input type ="submit" value="HITUNG">
</form>

<?php
if(isset($_POST["bil1"])){
$bil1 = $_POST ["bil1"];
$bil2 = $_POST ["bil2"];
$hitung = $bil1*$bil2;

echo "Hasil adalah =".$hitung;
}
?>

</body>
</html>
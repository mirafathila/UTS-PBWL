<?php
// kita panggil file koneksi, disetiap crud file koneksi harus tetap dipanggil
require_once('koneksi.php');
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Coba Crud</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <br>
                <a href="tambah.php" class="btn btn-success btn-md"><span class="fa fa-plus"></span> Tambah</a>
                <table class="table table-hover table-bordered" style="margin-top: 10px">
                    <tr class="success">
                        <th width="50px">No</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Harga Barang</th>
                        <th>Tanggal Masuk</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                    <?php
                    //diantara table row sisipkan sql untuk membaca data masuk
                    $sql = "SELECT * FROM barangmasuk";
                    $row = $koneksi->prepare($sql);
                    $row->execute();
                    $hasil = $row->fetchAll();
                    $a = 1; //ini untuk numbering
                    foreach ($hasil as $isi) { //disimpan dalam array, bisa juga pakai while
                    ?>
                        <tr>
                            <td><?php echo $a ?></td>
                            <td><?php echo $isi['namabarang'] ?></td>
                            <td><?php echo $isi['stok'] ?></td>
                            <td><?php echo $isi['harga'] ?></td>
                            <td><?php echo $isi['tanggal'] ?></td>
                            <td style="text-align: center;">
                                <a href="edit.php?id=<?php echo $isi['id_barang'] ?>" class="btn btn-success btn-md"><span class="fa fa-edit"></span></a>
                                <a onclick="return confirm('Apakah yakin data akan di hapus?')" href="hapus.php?id=<?php echo $isi['id_barang']; ?>" class="btn btn-danger btn-md"><span class="fa fa-trash"></span></a>
                            </td>
                        </tr>
                    <?php
                        $a++;
                    } //penutup array
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
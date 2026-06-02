<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query(
        $koneksi,
        "INSERT INTO pelanggan(nama,alamat,no_hp)
        VALUES('$nama','$alamat','$no_hp')"
    );

}
?>

<DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            Laundry App
        </a>

        <div class="navbar-nav">

            <a class="nav-link active" href="pelanggan.php">
                Pelanggan
            </a>

            <a class="nav-link" href="transaksi.php">
                Transaksi
            </a>

        </div>

    </div>
</nav>

<div class="container mt-5">

<h2 class="mb-4">Tambah Pelanggan</h2>

<form method="POST">

Nama:
<br>
<input type="text" name="nama" class="form-control">
<br><br>

Alamat:
<br>
<textarea name="alamat" class="form-control"></textarea>
<br><br>

No HP:
<br>
<input type="text" name="no_hp" class="form-control">
<br><br>

<button type="submit" name="simpan" class="btn btn-primary">
Simpan
</button>

</form>

<hr>

<h2 class="mt-5 mb-3">Data Pelanggan</h2>

<table class="table table-bordered table-striped table-hover">

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($koneksi, "SELECT * FROM pelanggan");

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['alamat']; ?></td>
<td><?php echo $d['no_hp']; ?></td>

<td>
<a href="edit_pelanggan.php?id=<?php echo $d['id_pelanggan']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_pelanggan.php?id=<?php echo $d['id_pelanggan']; ?>" class="btn btn-danger btn-sm">
Hapus
</a>


</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>

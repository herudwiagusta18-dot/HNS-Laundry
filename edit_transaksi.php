<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id_transaksi='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $id_pelanggan = $_POST['id_pelanggan'];
    $berat = $_POST['berat'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    mysqli_query($koneksi,"UPDATE transaksi SET
    id_pelanggan='$id_pelanggan',
    berat='$berat',
    harga='$harga',
    status='$status'
    WHERE id_transaksi='$id'");

    header("location:transaksi.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

    </style>

</head>

<body>

<div class="container mt-5">

    <div class="card p-4">

        <h2 class="mb-4">Edit Transaksi Laundry</h2>

        <form method="POST">

            <div class="mb-3">
                <label>ID Pelanggan</label>

                <input type="text"
                name="id_pelanggan"
                value="<?php echo $d['id_pelanggan']; ?>"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Berat Cucian</label>

                <input type="text"
                name="berat"
                value="<?php echo $d['berat']; ?>"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Harga</label>

                <input type="text"
                name="harga"
                value="<?php echo $d['harga']; ?>"
                class="form-control">
            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status" class="form-control">

                    <option><?php echo $d['status']; ?></option>

                    <option>Diproses</option>
                    <option>Menunggu Pembayaran</option>
                    <option>Selesai</option>

                </select>

            </div>

            <button type="submit"
            name="update"
            class="btn btn-primary">

                Update

            </button>

            <a href="transaksi.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

</body>
</html>
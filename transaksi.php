<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $id_pelanggan = $_POST['id_pelanggan'];
    $berat = $_POST['berat'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    mysqli_query($koneksi,
    "INSERT INTO transaksi VALUES(
    NULL,
    '$id_pelanggan',
    '$berat',
    '$harga',
    '$status'
    )");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Transaksi Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f4f7fb;
            font-family:Arial;
        }

        .navbar{

            background:linear-gradient(90deg,#0d6efd,#0b5ed7);

            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        .navbar-brand{

            font-weight:bold;
            font-size:28px;
        }

        .card-custom{

            border:none;

            border-radius:25px;

            box-shadow:0 5px 20px rgba(0,0,0,0.08);

            padding:35px;

            background:white;
        }

        .form-control{

            border-radius:12px;
            padding:12px;
        }

        .btn-custom{

            background:linear-gradient(90deg,#0d6efd,#4e9eff);

            color:white;

            border:none;

            border-radius:12px;

            padding:12px 25px;

            font-weight:bold;
        }

        .btn-custom:hover{
            opacity:0.9;
        }

        .table{

            border-radius:15px;
            overflow:hidden;
        }

        .table thead{

            background:#0d6efd;
            color:white;
        }

        .badge{

            padding:10px;
            border-radius:10px;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

    <a class="navbar-brand" href="#">
        HNS Laundry
    </a>

    <div class="ms-auto">

        <a href="index.php"
        class="btn btn-light me-2">

            Dashboard

        </a>

        <a href="pelanggan.php"
        class="btn btn-warning me-2">

            Pelanggan

        </a>

        <a href="logout.php"
        class="btn btn-danger">

            Logout

        </a>

    </div>

</div>

</nav>

<div class="container mt-5">

    <div class="card-custom mb-5">

        <h2 class="mb-4">

            <i class="fa fa-money-bill-wave"></i>

            Tambah Transaksi Laundry

        </h2>

        <form method="POST">

            <div class="row">

                <div class="col-md-3">

                    <label>ID Pelanggan</label>

                    <input type="text"
                    name="id_pelanggan"
                    class="form-control"
                    required>

                </div>

                <div class="col-md-3">

                    <label>Berat Cucian</label>

                    <input type="text"
                    name="berat"
                    class="form-control"
                    required>

                </div>

                <div class="col-md-3">

                    <label>Harga</label>

                    <input type="text"
                    name="harga"
                    class="form-control"
                    required>

                </div>

                <div class="col-md-3">

                    <label>Status</label>

                    <select name="status"
                    class="form-control">

                        <option>Diproses</option>
                        <option>Menunggu Pembayaran</option>
                        <option>Selesai</option>

                    </select>

                </div>

            </div>

            <button type="submit"
            name="simpan"
            class="btn-custom mt-4">

                <i class="fa fa-save"></i>

                Simpan Transaksi

            </button>

        </form>

    </div>

    <div class="card-custom">

        <h2 class="mb-4">

            <i class="fa fa-table"></i>

            Data Transaksi

        </h2>

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>ID Pelanggan</th>
                    <th>Berat</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            $data = mysqli_query($koneksi,
            "SELECT * FROM transaksi");

            while($d = mysqli_fetch_array($data)){

            ?>

            <tr>

                <td><?php echo $no++; ?></td>

                <td>
                    <?php echo $d['id_pelanggan']; ?>
                </td>

                <td>
                    <?php echo $d['berat']; ?> Kg
                </td>

                <td>
                    Rp <?php echo number_format($d['harga']); ?>
                </td>

                <td>

                    <?php

                    if($d['status']=="Selesai"){

                        echo "<span class='badge bg-success'>Selesai</span>";

                    }elseif($d['status']=="Menunggu Pembayaran"){

                        echo "<span class='badge bg-warning text-dark'>
                        Menunggu
                        </span>";

                    }else{

                        echo "<span class='badge bg-primary'>
                        Diproses
                        </span>";
                    }

                    ?>

                </td>

                <td>

                    <a href="edit_transaksi.php?id=<?php echo $d['id_transaksi']; ?>"
                    class="btn btn-warning btn-sm">

                        <i class="fa fa-edit"></i>

                    </a>

                    <a href="hapus_transaksi.php?id=<?php echo $d['id_transaksi']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus data?')">

                        <i class="fa fa-trash"></i>

                    </a>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
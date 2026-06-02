<?php
include 'koneksi.php';

$pelanggan = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM pelanggan"));

$transaksi = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM transaksi"));
?>

<!DOCTYPE html>
<html>
<head>

    <title>HNS Laundry Dashboard</title>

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

        .hero{

            background:linear-gradient(135deg,#0d6efd,#3a8bfd);

            color:white;

            padding:70px;
            border-radius:25px;

            margin-top:40px;

            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        .hero h1{
            font-size:50px;
            font-weight:bold;
        }

        .card-box{

            border:none;
            border-radius:25px;

            padding:35px;

            color:white;

            transition:0.3s;

            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .card-box:hover{

            transform:translateY(-10px);

            box-shadow:0 15px 30px rgba(0,0,0,0.15);
        }

        .blue{
            background:linear-gradient(135deg,#0d6efd,#4e9eff);
        }

        .green{
            background:linear-gradient(135deg,#198754,#39c97c);
        }

        .icon{
            font-size:50px;
            opacity:0.8;
        }

        .btn-custom{

            border:none;
            border-radius:12px;

            padding:10px 25px;

            background:white;

            color:black;

            font-weight:bold;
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

        <a href="pelanggan.php"
        class="btn btn-light me-2">

            Pelanggan

        </a>

        <a href="transaksi.php"
        class="btn btn-warning me-2">

            Transaksi

        </a>

        <a href="logout.php"
        class="btn btn-danger">

            Logout

        </a>

    </div>

</div>

</nav>

<div class="container">

    <div class="hero text-center">

        <h1>
            Selamat Datang 👋
        </h1>

        <p class="mt-3">

            Sistem Informasi Laundry berbasis Cloud Computing
            dengan arsitektur Frontend, Backend, dan Database VM.

        </p>

    </div>

    <div class="row mt-5 justify-content-center">

        <div class="col-md-4">

            <div class="card-box blue text-center">

                <i class="fa fa-users icon"></i>

                <h2 class="mt-4">
                    <?php echo $pelanggan; ?>
                </h2>

                <h4>Total Pelanggan</h4>

                <a href="pelanggan.php"
                class="btn btn-custom mt-3">

                    Kelola

                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-box green text-center">

                <i class="fa fa-money-bill-wave icon"></i>

                <h2 class="mt-4">
                    <?php echo $transaksi; ?>
                </h2>

                <h4>Total Transaksi</h4>

                <a href="transaksi.php"
                class="btn btn-custom mt-3">

                    Kelola

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
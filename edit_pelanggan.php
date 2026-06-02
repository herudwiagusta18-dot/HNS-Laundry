<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM pelanggan WHERE id_pelanggan='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($koneksi,
    "UPDATE pelanggan SET
    nama='$nama',
    alamat='$alamat',
    no_hp='$no_hp'
    WHERE id_pelanggan='$id'");

    header("location:pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Pelanggan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f4f7fb;
            font-family:Arial;
        }

        .card-custom{

            border:none;

            border-radius:25px;

            padding:40px;

            box-shadow:0 5px 20px rgba(0,0,0,0.08);

            background:white;
        }

        .form-control{

            border-radius:12px;

            padding:12px;
        }

        .btn-custom{

            background:linear-gradient(90deg,#0d6efd,#4e9eff);

            border:none;

            color:white;

            border-radius:12px;

            padding:12px 25px;

            font-weight:bold;
        }

        .btn-custom:hover{
            opacity:0.9;
        }

    </style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card-custom">

                <h2 class="mb-4">

                    <i class="fa fa-user-edit"></i>

                    Edit Pelanggan

                </h2>

                <form method="POST">

                    <div class="mb-3">

                        <label>Nama Pelanggan</label>

                        <input type="text"
                        name="nama"
                        value="<?php echo $d['nama']; ?>"
                        class="form-control"
                        required>

                    </div>

                    <div class="mb-3">

                        <label>Alamat</label>

                        <textarea
                        name="alamat"
                        class="form-control"
                        rows="3"
                        required><?php echo $d['alamat']; ?></textarea>

                    </div>

                    <div class="mb-4">

                        <label>No HP</label>

                        <input type="text"
                        name="no_hp"
                        value="<?php echo $d['no_hp']; ?>"
                        class="form-control"
                        required>

                    </div>

                    <button type="submit"
                    name="update"
                    class="btn-custom">

                        <i class="fa fa-save"></i>

                        Update Data

                    </button>

                    <a href="pelanggan.php"
                    class="btn btn-secondary ms-2">

                        Kembali

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($koneksi,
    "SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'");

    $cek = mysqli_num_rows($data);

    if($cek > 0){

        $_SESSION['username'] = $username;

        header("location:index.php");

    }else{

        echo "
        <script>
        alert('Login gagal!');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>HNS Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f4f4f4;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial;
        }

        .login-box{

            width:450px;
            background:white;
            padding:40px;
            border-radius:20px;

            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .logo-circle{

            width:80px;
            height:80px;

            border:4px solid #0d6efd;

            border-radius:50%;

            display:flex;
            justify-content:center;
            align-items:center;

            margin:auto;

            font-size:30px;
            font-weight:bold;
            color:#0d6efd;
        }

        .logo-text{

            text-align:center;
            margin-top:15px;
        }

        .logo-text h3{

            color:#0d6efd;
            font-weight:bold;
            margin-bottom:0;
        }

        .logo-text p{

            color:gray;
            font-style:italic;
        }

        .btn-login{

            background:#0d6efd;
            color:white;
            border:none;
            border-radius:10px;
            padding:12px;
            width:100%;
            font-size:18px;
        }

        .btn-login:hover{
            background:#0b5ed7;
        }

    </style>

</head>

<body>

<div class="login-box">

    <div class="logo-circle">
        HNS
    </div>

    <div class="logo-text">

        <h3>HNS Laundry</h3>

        <p>Clean clothes, happy life!</p>

    </div>

    <h4 class="text-center mt-4 mb-4">
        Masuk ke Akun Anda
    </h4>

    <form method="POST">

        <div class="mb-3">

            <label>Username</label>

            <input type="text"
            name="username"
            class="form-control p-3"
            placeholder="Username"
            required>

        </div>

        <div class="mb-4">

            <label>Password</label>

            <div class="input-group">

                <input type="password"
                name="password"
                id="password"
                class="form-control p-3"
                placeholder="Password"
                required>

                <span class="input-group-text">

                    <i class="fa fa-eye"
                    onclick="togglePassword()"
                    style="cursor:pointer"></i>

                </span>

            </div>

        </div>

        <button type="submit"
        name="login"
        class="btn-login">

            Masuk
            <i class="fa fa-arrow-right"></i>

        </button>

    </form>

</div>

<script>

function togglePassword(){

    var x = document.getElementById("password");

    if(x.type === "password"){

        x.type = "text";

    }else{

        x.type = "password";
    }
}

</script>

</body>
</html>
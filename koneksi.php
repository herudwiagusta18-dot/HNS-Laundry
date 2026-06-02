<?php

$koneksi = mysqli_connect("192.168.1.9", "laundry", "12345", "laundry_db");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


?>

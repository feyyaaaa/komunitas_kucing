<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "komunitas_kucing";


$koneksi = mysqli_connect($host, $user, $password, $database);


if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
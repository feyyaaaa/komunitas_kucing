<?php
session_start();

 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $conn = mysqli_connect("localhost", "root", "", "komunitas_kucing");

    $nama        = htmlspecialchars(trim($_POST['nama_lengkap'] ?? ''));
    $tgl_lahir   = htmlspecialchars(trim($_POST['tanggal_lahir'] ?? ''));
    $kel_umur    = htmlspecialchars(trim($_POST['kelompok_umur'] ?? ''));
    $jenis_kel   = htmlspecialchars(trim($_POST['jenis_kelamin'] ?? ''));
    $hobi        = isset($_POST['hobi']) ? implode(', ', $_POST['hobi']) : '';
    $asal        = htmlspecialchars(trim($_POST['asal_daerah'] ?? ''));
    $alasan      = htmlspecialchars(trim($_POST['alasan'] ?? ''));
 

    $sql = "INSERT INTO anggota (nama, tanggal_lahir, kelompok_umur, jenis_kelamin, hobi, asal_daerah, alasan)
            VALUES ('$nama', '$tgl_lahir', '$kel_umur', '$jenis_kel', '$hobi', '$asal', '$alasan')";

    mysqli_query($conn, $sql);

    $_SESSION['sudah_daftar'] = true;
    $_SESSION['nama'] = $nama;

    header("Location: design.php");
    exit();

} else {
    header("Location: login.php");
    exit();
}
?>
<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

$institusi    = mysqli_real_escape_string($conn, $_POST['institusi']);
$jurusan      = mysqli_real_escape_string($conn, $_POST['jurusan']);
$tahun_masuk  = mysqli_real_escape_string($conn, $_POST['tahun_masuk']);
$tahun_lulus  = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);

$query = mysqli_query($conn, "INSERT INTO pendidikan
(institusi, jurusan, tahun_masuk, tahun_lulus)
VALUES
('$institusi','$jurusan','$tahun_masuk','$tahun_lulus')");

if($query){
    header("Location: pendidikan.php");
    exit();
}else{
    echo "Gagal menyimpan data : ".mysqli_error($conn);
}
?>
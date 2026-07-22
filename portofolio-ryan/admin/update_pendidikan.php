<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

$id           = $_POST['id'];
$institusi    = mysqli_real_escape_string($conn,$_POST['institusi']);
$jurusan      = mysqli_real_escape_string($conn,$_POST['jurusan']);
$tahun_masuk  = mysqli_real_escape_string($conn,$_POST['tahun_masuk']);
$tahun_lulus  = mysqli_real_escape_string($conn,$_POST['tahun_lulus']);

$query = mysqli_query($conn,"UPDATE pendidikan SET

institusi='$institusi',
jurusan='$jurusan',
tahun_masuk='$tahun_masuk',
tahun_lulus='$tahun_lulus'

WHERE id='$id'");

if($query){
    header("Location: pendidikan.php");
    exit();
}else{
    echo "Gagal update data : ".mysqli_error($conn);
}
?>
<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

if(isset($_POST['simpan'])){
    $posisi     = mysqli_real_escape_string($conn, $_POST['posisi']);
    $perusahaan = mysqli_real_escape_string($conn, $_POST['perusahaan']);
    $tahun      = mysqli_real_escape_string($conn, $_POST['tahun']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = "INSERT INTO pengalaman (posisi, perusahaan, tahun, deskripsi) VALUES ('$posisi', '$perusahaan', '$tahun', '$deskripsi')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Berhasil menambah data pengalaman!'); window.location='pengalaman.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ke database!'); window.location='pengalaman.php';</script>";
    }
} else {
    header("Location: pengalaman.php");
}
?>
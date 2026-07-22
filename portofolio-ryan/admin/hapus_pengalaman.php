<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM pengalaman WHERE id = '$id'";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data pengalaman berhasil dihapus!'); window.location='pengalaman.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='pengalaman.php';</script>";
    }
} else {
    header("Location: pengalaman.php");
}
?>
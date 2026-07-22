<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM pendidikan WHERE id='$id'");

header("Location: pendidikan.php");
exit();
?>
<?php
include '../config/koneksi.php';

$id=$_POST['id'];
$posisi=$_POST['posisi'];
$perusahaan=$_POST['perusahaan'];
$tahun=$_POST['tahun'];
$deskripsi=$_POST['deskripsi'];

mysqli_query($conn,"
UPDATE pengalaman
SET
posisi='$posisi',
perusahaan='$perusahaan',
tahun='$tahun',
deskripsi='$deskripsi'
WHERE id='$id'
");

header("Location: pengalaman.php");
<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_portofolio_ryan"
);

if(!$conn){
    die("Koneksi database gagal");
}
?>
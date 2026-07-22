<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM portfolio_design
    WHERE id='$id'"
);

header("Location: portfolio.php");
exit();
<?php
session_start();
// Hapus semua session yang aktif
session_unset();
session_destroy();

// Tendang kembali ke halaman login utama
header("Location: login.php");
exit();
?>
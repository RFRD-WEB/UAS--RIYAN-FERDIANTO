<?php
session_start();

// Proteksi halaman admin
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

if(isset($_POST['simpan'])){
    $judul      = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tanggal    = date('Y-m-d'); // Mengisi otomatis tanggal hari ini

    // Pengaturan Gambar
    $rand       = rand();
    $ekstensi   = array('png','jpg','jpeg','gif','webp');
    $filename   = $_FILES['gambar']['name'];
    $ukuran     = $_FILES['gambar']['size'];
    $ext        = pathinfo($filename, PATHINFO_EXTENSION);

    // Validasi Ekstensi File Gambar
    if(!in_array(strtolower($ext), $ekstensi)){
        echo "<script>alert('Gagal! Ekstensi file harus berupa JPG, JPEG, PNG, WEBP, atau GIF'); window.location='portfolio.php';</script>";
    } else {
        // Batasi ukuran file gambar maksimal 5MB
        if($ukuran < 5242880){		
            // Menggabungkan angka acak dengan nama file asli agar nama file unik (tidak bentrok)
            $nama_gambar_baru = $rand.'_'.$filename;
            
            // Proses memindahkan file gambar dari folder temporer server ke folder uploads projek kita
            // Jalur keluar 1 tingkat dari folder admin (../) lalu masuk ke folder uploads/
            if(move_uploaded_file($_FILES['gambar']['tmp_name'], '../uploads/'.$nama_gambar_baru)){
                
                // Query simpan data ke database
                $query = "INSERT INTO portfolio_design (judul, kategori, deskripsi, gambar, tanggal_upload) 
                          VALUES ('$judul', '$kategori', '$deskripsi', '$nama_gambar_baru', '$tanggal')";
                
                if(mysqli_query($conn, $query)){
                    echo "<script>alert('Berhasil menambah portfolio baru!'); window.location='portfolio.php';</script>";
                } else {
                    echo "<script>alert('Gagal menyimpan data ke database!'); window.location='portfolio.php';</script>";
                }
            } else {
                echo "<script>alert('Gagal mengupload file! Pastikan folder uploads sudah dibuat di luar folder admin.'); window.location='portfolio.php';</script>";
            }
        } else {
            echo "<script>alert('Gagal! Ukuran file terlalu besar (Maksimal 5MB)'); window.location='portfolio.php';</script>";
        }
    }
} else {
    // Jika mencoba akses langsung file ini tanpa mengisi form
    header("Location: portfolio.php");
}
?>
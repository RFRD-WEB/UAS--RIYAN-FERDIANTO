<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

// Ambil semua data pengalaman
$data = mysqli_query($conn, "SELECT * FROM pengalaman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengalaman Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body{
            background:#0f172a;
            color:#fff;
            font-family:'Segoe UI',sans-serif;
        }
        .container{
            margin-top:35px;
            max-width:1100px;
        }
        .btn-primary{
            background:linear-gradient(135deg,#7c3aed,#2563eb);
            border:none;
            border-radius:12px;
            padding:10px 22px;
            transition: 0.3s;
        }
        .btn-primary:hover{
            transform:translateY(-2px);
            background:linear-gradient(135deg,#6d28d9,#1d4ed8);
        }
        .btn-outline-light-custom {
            color: #cbd5e1;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 6px 16px;
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-outline-light-custom:hover {
            background: rgba(255,255,255,0.05);
            color: #fff;
        }
        .experience-card {
            background: #1e293b;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid rgba(255,255,255,.08);
            transition: 0.3s;
        }
        .experience-card:hover {
            border-color: rgba(124, 58, 237, 0.4);
        }
    </style>
</head>
<body>

<div class="container">
    <!-- NAVIGASI BACK/MENU ATAS -->
    <div class="d-flex gap-2 mb-4">
        <!-- Sesuaikan portfolio.php jika file utama kamu bernama index.php -->
        <a href="portfolio.php" class="btn-outline-light-custom">
            <i class="fa fa-arrow-left me-2"></i>Kembali ke Portfolio
        </a>
        <a href="../index.php" class="btn-outline-light-custom" target="_blank">
            <i class="fa fa-globe me-2"></i>Lihat Web Depan
        </a>
    </div>

    <!-- HEADER & TOMBOL TAMBAH -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa fa-briefcase text-purple me-2"></i>Pengalaman Kerja / Organisasi</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahPengalaman">
            <i class="fa fa-plus me-2"></i>Tambah Pengalaman
        </button>
    </div>

    <hr style="border-color: rgba(255,255,255,0.1); margin-bottom: 30px;">

    <!-- LIST DATA PENGALAMAN -->
    <div class="row">
        <?php 
        if(mysqli_num_rows($data) > 0) {
            while($d = mysqli_fetch_assoc($data)){ 
        ?>
            <div class="col-12 mb-3">
                <div class="experience-card d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold text-warning mb-1"><?php echo $d['posisi']; ?></h4>
                        <h5 class="text-white-50 mb-2">
                            <i class="fa fa-building me-2" style="font-size: 14px;"></i><?php echo $d['perusahaan']; ?> 
                            <span class="mx-2">|</span> 
                            <span class="text-info" style="font-size: 14px;"><i class="fa fa-calendar-days me-2"></i><?php echo $d['tahun']; ?></span>
                        </h5>
                        <p class="m-0 text-secondary" style="line-height: 1.6; max-width: 850px;"><?php echo nl2br($d['deskripsi']); ?></p>
                    </div>
                   <div class="d-flex gap-2">

    <a href="edit_pengalaman.php?id=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm">
        <i class="fa fa-pen"></i>
    </a>

    <a href="hapus_pengalaman.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Apakah kamu yakin ingin menghapus pengalaman ini?')">
        <i class="fa fa-trash"></i>
    </a>

</div>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "
            <div class='col-12 text-center text-secondary py-5'>
                <i class='fa fa-folder-open fa-3x mb-3' style='opacity: 0.5;'></i>
                <p>Belum ada data pengalaman yang tersimpan.</p>
            </div>";
        }
        ?>
    </div>
</div>

<!-- MODAL POPUP FORM TAMBAH PENGALAMAN -->
<div class="modal fade" id="tambahPengalaman" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: #1e293b; color: #fff; border: 1px solid rgba(255,255,255,.08); border-radius: 18px;">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,.08);">
        <h5 class="modal-title" id="modalLabel"><i class="fa fa-plus-circle me-2"></i>Tambah Pengalaman Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="proses_pengalaman.php" method="POST">
        <div class="modal-body">
          
          <div class="mb-3">
            <label class="form-label">Posisi / Jabatan</label>
            <input type="text" name="posisi" class="form-control" placeholder="Contoh: Graphic Designer Percetakan" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nama Perusahaan / Instansi / Organisasi</label>
            <input type="text" name="perusahaan" class="form-control" placeholder="Contoh: CV. Cetak Kilat / Universitas" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Tahun / Durasi</label>
            <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2024 - Sekarang atau 2025" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi Tugas / Pekerjaan</label>
            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan secara singkat apa saja tanggung jawab atau project yang kamu handle di sini..." style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required></textarea>
          </div>

        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,.08);">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan Pengalaman</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
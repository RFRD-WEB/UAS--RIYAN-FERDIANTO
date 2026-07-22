<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

// Ambil semua data portfolio
$data = mysqli_query($conn,"SELECT * FROM portfolio_design ORDER BY id DESC");

// Total portfolio
$totalQuery = mysqli_query($conn,"SELECT COUNT(*) AS total FROM portfolio_design");
$total = mysqli_fetch_assoc($totalQuery);

// Total kategori
$kategoriQuery = mysqli_query($conn,"
SELECT COUNT(DISTINCT kategori) AS total
FROM portfolio_design
");
$kat = mysqli_fetch_assoc($kategoriQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portfolio Admin</title>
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
            max-width:1350px;
        }
        .btn-primary{
            background:linear-gradient(135deg,#7c3aed,#2563eb);
            border:none;
            border-radius:12px;
            padding:10px 22px;
            transition: .3s;
        }
        .btn-primary:hover{
            transform:translateY(-2px);
            background:linear-gradient(135deg,#6d28d9,#1d4ed8);
        }
        .portfolio-card{
            background:#1e293b;
            border-radius:18px;
            overflow:hidden;
            transition:.35s;
            border:1px solid rgba(255,255,255,.08);
        }
        .portfolio-card:hover{
            transform:translateY(-8px);
            box-shadow:0 15px 35px rgba(0,0,0,.35);
        }
        .portfolio-img{
            width:100%;
            height:230px;
            object-fit:cover;
        }
        .portfolio-body{
            padding:20px;
        }
        .portfolio-category{
            background:linear-gradient(135deg,#7c3aed,#2563eb);
            padding:4px 12px;
            border-radius:50px;
            font-size:12px;
            display: inline-block;
        }
        .portfolio-title{
            font-size:20px;
            font-weight:700;
            margin-top:15px;
        }
        .portfolio-desc{
            color:#cbd5e1;
            min-height:65px;
            margin-top: 10px;
        }
        .portfolio-footer{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-top:15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2><i class="fa fa-image me-2"></i>Portfolio Saya</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah">
            <i class="fa fa-plus me-2"></i>Tambah Portfolio
        </button>
    </div>

    <div class="row">
        <?php while($d=mysqli_fetch_assoc($data)){ ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="portfolio-card">
                <!-- File gambar diambil keluar folder admin dulu baru masuk ke uploads -->
                <img src="../uploads/<?php echo $d['gambar']; ?>" class="portfolio-img" alt="Gambar Portfolio">
                <div class="portfolio-body">
                    <span class="portfolio-category">
                        <?php echo $d['kategori']; ?>
                    </span>
                    <div class="portfolio-title">
                        <?php echo $d['judul']; ?>
                    </div>
                    <div class="portfolio-desc">
                        <?php echo $d['deskripsi']; ?>
                    </div>
                    <div class="portfolio-footer">
                        <small class="text-secondary">
                            <i class="fa fa-calendar me-1"></i>
                            <?php echo $d['tanggal_upload']; ?>
                        </small>
                        <div>
                            <a href="edit_portofolio.php?id=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-pen"></i>
                            </a>
                            <a href="hapus_portofolio.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus portfolio ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<!-- Modal Form Tambah Portfolio -->
<div class="modal fade" id="tambah" tabindex="-1" aria-labelledby="tambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: #1e293b; color: #fff; border: 1px solid rgba(255,255,255,.08); border-radius: 18px;">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,.08);">
        <h5 class="modal-title" id="tambahLabel"><i class="fa fa-plus-circle me-2"></i>Tambah Portfolio Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          
          <div class="mb-3">
            <label class="form-label">Judul Project</label>
            <input type="text" name="judul" class="form-control" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" placeholder="Contoh: Web Design, UI/UX" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Upload Gambar</label>
            <input type="file" name="gambar" class="form-control" style="background: #0f172a; color: #fff; border: 1px solid rgba(255,255,255,.1);" accept="image/*" required>
          </div>

        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,.08);">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan Portfolio</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
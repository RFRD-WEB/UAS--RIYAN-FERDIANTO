<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM pendidikan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Pendidikan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI,sans-serif;
}
.container{
    max-width:1100px;
    margin-top:35px;
}
.card-item{
    background:#1e293b;
    border-radius:15px;
    padding:20px;
    border:1px solid rgba(255,255,255,.08);
    margin-bottom:20px;
}
.btn-primary{
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
}
</style>

</head>
<body>

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
<h2><i class="fa-solid fa-graduation-cap"></i> Pendidikan</h2>

<button class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#tambahPendidikan">
<i class="fa fa-plus"></i>
Tambah Pendidikan
</button>

</div>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<div class="card-item">

<div class="d-flex justify-content-between">

<div>

<h4><?= $d['institusi']; ?></h4>

<p class="mb-1">
<?= $d['jurusan']; ?>
</p>

<span class="text-info">
<?= $d['tahun_masuk']; ?>
-
<?= $d['tahun_lulus']; ?>
</span>

</div>

<div>

<a href="edit_pendidikan.php?id=<?= $d['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fa fa-pen"></i>

</a>

<a href="hapus_pendidikan.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">

<i class="fa fa-trash"></i>

</a>

</div>

</div>

</div>

<?php } ?>

</div>


<!-- Modal Tambah -->

<div class="modal fade" id="tambahPendidikan">

<div class="modal-dialog">

<div class="modal-content"
style="background:#1e293b;color:white;">

<form action="proses_pendidikan.php" method="POST">

<div class="modal-header">

<h5>Tambah Pendidikan</h5>

<button class="btn-close btn-close-white"
data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<div class="mb-3">
<label>Institusi</label>
<input type="text"
name="institusi"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Jurusan</label>
<input type="text"
name="jurusan"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Tahun Masuk</label>
<input type="number"
name="tahun_masuk"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Tahun Lulus</label>
<input type="number"
name="tahun_lulus"
class="form-control"
required>
</div>

</div>

<div class="modal-footer">

<button
class="btn btn-secondary"
data-bs-dismiss="modal">
Batal
</button>

<button
class="btn btn-primary"
type="submit">
Simpan
</button>

</div>

</form>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
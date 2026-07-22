<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM pengalaman WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Pengalaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    color:white;
}
.container{
    max-width:700px;
    margin-top:50px;
}
.form-control{
    background:#1e293b;
    color:white;
    border:1px solid rgba(255,255,255,.1);
}
</style>

</head>
<body>

<div class="container">

<h3 class="mb-4">Edit Pengalaman</h3>

<form action="update_pengalaman.php" method="POST">

<input type="hidden" name="id" value="<?= $d['id']; ?>">

<div class="mb-3">
<label>Posisi</label>
<input type="text" name="posisi" class="form-control"
value="<?= $d['posisi']; ?>">
</div>

<div class="mb-3">
<label>Perusahaan</label>
<input type="text" name="perusahaan" class="form-control"
value="<?= $d['perusahaan']; ?>">
</div>

<div class="mb-3">
<label>Tahun / Durasi</label>
<input type="text" name="tahun" class="form-control"
value="<?= $d['tahun']; ?>">
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi" rows="5" class="form-control"><?= $d['deskripsi']; ?></textarea>
</div>

<button class="btn btn-primary">
Simpan Perubahan
</button>

<a href="pengalaman.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>
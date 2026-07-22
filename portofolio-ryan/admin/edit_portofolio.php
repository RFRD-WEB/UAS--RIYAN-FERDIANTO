<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM portfolio_design WHERE id='$id'"
    )
);

if(isset($_POST['update']))
{
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    if($_FILES['gambar']['name'] != '')
    {
        $gambar = time().'_'.$_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$gambar
        );

        mysqli_query(
            $conn,
            "UPDATE portfolio_design SET
            judul='$judul',
            kategori='$kategori',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id='$id'"
        );
    }
    else
    {
        mysqli_query(
            $conn,
            "UPDATE portfolio_design SET
            judul='$judul',
            kategori='$kategori',
            deskripsi='$deskripsi'
            WHERE id='$id'"
        );
    }

    header("Location: portfolio.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Portfolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    color:white;
}

.card{
    background:#1e293b;
    border:none;
    border-radius:20px;
}

.form-control{
    background:#0f172a;
    color:white;
    border:1px solid rgba(255,255,255,.1);
}

.form-control:focus{
    background:#0f172a;
    color:white;
}
</style>

</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Edit Portfolio</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Judul</label>
<input
type="text"
name="judul"
class="form-control"
value="<?= $data['judul']; ?>"
required>
</div>

<div class="mb-3">
<label>Kategori</label>
<input
type="text"
name="kategori"
class="form-control"
value="<?= $data['kategori']; ?>"
required>
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea
name="deskripsi"
class="form-control"
rows="4"
required><?= $data['deskripsi']; ?></textarea>
</div>

<div class="mb-3">

<label>Gambar Saat Ini</label>

<br>

<img
src="../uploads/<?= $data['gambar']; ?>"
width="250"
class="img-fluid rounded">

</div>

<div class="mb-3">
<label>Ganti Gambar (Opsional)</label>
<input
type="file"
name="gambar"
class="form-control">
</div>

<button
type="submit"
name="update"
class="btn btn-primary">
Update Portfolio
</button>

<a
href="portfolio.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</body>
</html>
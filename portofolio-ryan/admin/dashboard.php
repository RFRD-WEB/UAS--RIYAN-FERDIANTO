<?php
session_start();

if(!isset($_SESSION['login']))
{
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

/* =========================
   DATABASE
========================= */

$skill = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM skill")
);

$pendidikan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pendidikan")
);

$pengalaman = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pengalaman")
);

$portfolio = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM portfolio_design")
);

$profil = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM profil LIMIT 1")
);

$kontak = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM kontak LIMIT 1")
);

$nama = $profil['nama'] ?? 'Riyan';
$foto = $profil['foto'] ?? 'default.png';
$bio  = $profil['bio'] ?? 'Designer Grafis';

$pengalaman_terbaru = mysqli_query(
    $conn,
    "SELECT * FROM pengalaman ORDER BY id DESC LIMIT 3"
);

$portfolio_terbaru = mysqli_query(
    $conn,
    "SELECT * FROM portfolio_design ORDER BY id DESC LIMIT 6"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif}
body{
background:#07070b;
color:#fff;
overflow-x:hidden;
}
body:before{
content:"";
position:fixed;
width:500px;height:500px;
background:#7c3aed;
filter:blur(180px);
top:-200px;left:-150px;
opacity:.5;
z-index:-2;
}
body:after{
content:"";
position:fixed;
width:500px;height:500px;
background:#2563eb;
filter:blur(180px);
bottom:-200px;right:-150px;
opacity:.5;
z-index:-2;
}
.sidebar{
position:fixed;
left:0;top:0;
width:260px;
height:100vh;
background:rgba(15,15,25,.8);
backdrop-filter:blur(20px);
border-right:1px solid rgba(255,255,255,.08);
padding:25px;
}
.logo{
font-size:28px;
font-weight:800;
margin-bottom:40px;
}
.logo i{color:#8b5cf6}
.sidebar a{
display:block;
padding:14px 18px;
margin-bottom:10px;
border-radius:14px;
text-decoration:none;
color:#ddd;
transition:.3s;
}
.sidebar a:hover{
background:rgba(139,92,246,.15);
transform:translateX(8px);
color:#fff;
}
.content{
margin-left:280px;
padding:30px;
}
.glass{
background:rgba(255,255,255,.05);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.08);
border-radius:24px;
}
.hero{
padding:35px;
display:flex;
align-items:center;
gap:25px;
margin-bottom:25px;
}
.avatar{
width:130px;
height:130px;
border-radius:50%;
object-fit:cover;
border:4px solid #8b5cf6;
box-shadow:0 0 30px #8b5cf6,0 0 60px #2563eb;
}
.hero h1{font-size:48px}
.hero p{color:#cfcfcf}
.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:25px;
}
.card{
padding:25px;
text-align:center;
transition:.3s;
}
.card:hover{
transform:translateY(-8px);
}
.icon{
width:70px;height:70px;
margin:auto;
border-radius:20px;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,#8b5cf6,#2563eb);
font-size:28px;
margin-bottom:15px;
}
.card h2{font-size:42px}
.section{
padding:25px;
margin-bottom:25px;
}
.section h3{
margin-bottom:20px;
}
.grid2{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}
.item{
padding:15px;
background:rgba(255,255,255,.04);
border-radius:15px;
margin-bottom:10px;
}
.portfolio-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
}
.portfolio-card{
overflow:hidden;
border-radius:20px;
background:rgba(255,255,255,.05);
}
.portfolio-card img{
width:100%;
height:220px;
object-fit:cover;
display:block;
}
.portfolio-body{
padding:15px;
}
.contact-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:15px;
}
.contact-grid a{
padding:15px;
text-decoration:none;
color:#fff;
background:rgba(255,255,255,.05);
border-radius:14px;
display:block;
}
@media(max-width:900px){
.sidebar{
width:100%;
height:auto;
position:relative;
}
.content{
margin-left:0;
}
.hero{
flex-direction:column;
text-align:center;
}
.grid2{
grid-template-columns:1fr;
}
}
</style>
</head>
<body>

<div class="sidebar">
<div class="logo"><i class="fa-solid fa-layer-group"></i> PORTFOLIO</div>

<a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
<a href="profil.php"><i class="fa-solid fa-user"></i> Profil</a>
<a href="skill.php"><i class="fa-solid fa-code"></i> Skill</a>
<a href="pendidikan.php" class="btn btn-primary">
    <i class="fa-solid fa-graduation-cap me-2"></i>
    Pendidikan
</a>
<a href="pendidikan.php"><i class="fa-solid fa-graduation-cap"></i> Pendidikan</a>
<a href="pengalaman.php"><i class="fa-solid fa-briefcase"></i> Pengalaman</a>
<a href="portfolio.php"><i class="fa-solid fa-image"></i> Portfolio</a>
<a href="kontak.php"><i class="fa-solid fa-phone"></i> Kontak</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="content">

<div class="glass hero">
<img src="../uploads/<?php echo $foto; ?>" class="avatar">
<div>
<h1><?php echo $nama; ?></h1>
<p><?php echo $bio; ?></p>
</div>
</div>

<div class="stats">
<div class="glass card">
<div class="icon"><i class="fa-solid fa-code"></i></div>
<h2><?php echo $skill; ?></h2>
<p>Total Skill</p>
</div>

<div class="glass card">
<div class="icon"><i class="fa-solid fa-graduation-cap"></i></div>
<h2><?php echo $pendidikan; ?></h2>
<p>Pendidikan</p>
</div>

<div class="glass card">
<div class="icon"><i class="fa-solid fa-briefcase"></i></div>
<h2><?php echo $pengalaman; ?></h2>
<p>Pengalaman</p>
</div>

<div class="glass card">
<div class="icon"><i class="fa-solid fa-image"></i></div>
<h2><?php echo $portfolio; ?></h2>
<p>Portfolio</p>
</div>
</div>

<div class="grid2">
<div class="glass section">
<h3>Pengalaman Terbaru</h3>
<?php while($row=mysqli_fetch_assoc($pengalaman_terbaru)){ ?>
<div class="item">
<strong><?php echo $row['posisi']; ?></strong><br>
<?php echo $row['perusahaan']; ?>
</div>
<?php } ?>
</div>

<div class="glass section">
<h3>Kontak</h3>
<div class="contact-grid">
<a href="#"><i class="fa-solid fa-envelope"></i> <?php echo $kontak['email'] ?? '-'; ?></a>
<a href="#"><i class="fa-brands fa-whatsapp"></i> <?php echo $kontak['whatsapp'] ?? '-'; ?></a>
<a href="#"><i class="fa-brands fa-instagram"></i> Instagram</a>
<a href="#"><i class="fa-brands fa-linkedin"></i> LinkedIn</a>
<a href="#"><i class="fa-brands fa-github"></i> Github</a>
</div>
</div>
</div>

<div class="glass section">
<h3>Portfolio Terbaru</h3>
<div class="portfolio-grid">
<?php while($p=mysqli_fetch_assoc($portfolio_terbaru)){ ?>
<div class="portfolio-card">
<img src="../uploads/<?php echo $p['gambar']; ?>">
<div class="portfolio-body">
<h4><?php echo $p['judul']; ?></h4>
<p><?php echo $p['kategori']; ?></p>
</div>
</div>
<?php } ?>
</div>
</div>

</div>
</body>
</html>

<?php
include 'config/koneksi.php';

$profil = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM profil LIMIT 1"));
$kontak = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM kontak LIMIT 1"));

$skill = mysqli_query($conn,"SELECT * FROM skill");
$pendidikan = mysqli_query($conn,"SELECT * FROM pendidikan");
$pengalaman = mysqli_query($conn,"SELECT * FROM pengalaman");
$portfolio = mysqli_query($conn,"SELECT * FROM portfolio_design ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Portofolio Riyan</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
scroll-behavior:smooth;
}

body{
background:#050505;
color:white;
overflow-x:hidden;
}

body::before{
content:'';
position:fixed;
width:600px;
height:600px;
background:#7c3aed;
border-radius:50%;
filter:blur(250px);
top:-250px;
left:-200px;
opacity:.4;
z-index:-1;
}

body::after{
content:'';
position:fixed;
width:500px;
height:500px;
background:#2563eb;
border-radius:50%;
filter:blur(250px);
bottom:-250px;
right:-150px;
opacity:.4;
z-index:-1;
}

.container{
width:90%;
max-width:1200px;
margin:auto;
}

.navbar{
position:fixed;
top:0;
left:0;
width:100%;
z-index:999;
padding:20px 0;
backdrop-filter:blur(20px);
background:rgba(0,0,0,.35);
border-bottom:1px solid rgba(255,255,255,.1);
}

.nav-content{
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:24px;
font-weight:700;
}

.logo span{
color:#8b5cf6;
}

.menu{
display:flex;
gap:25px;
align-items:center;
}

.menu a{
text-decoration:none;
color:white;
font-size:15px;
}

.login-btn{
padding:10px 22px;
border-radius:30px;
text-decoration:none;
background:linear-gradient(45deg,#7c3aed,#2563eb);
color:white;
font-weight:600;
}

.hero{
min-height:100vh;
display:flex;
align-items:center;
padding-top:120px;
}

.hero-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
}

.hero h1{
font-size:55px;
line-height:1.1;
margin-bottom:20px;
}

.hero h1 span{
background:linear-gradient(90deg,#8b5cf6,#2563eb);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
color:#cfcfcf;
line-height:1.8;
margin-bottom:30px;
}

.hero-img{
display:flex;
justify-content:center;
}

.hero-img img{
width:350px;
height:350px;
object-fit:cover;
border-radius:50%;
border:5px solid rgba(255,255,255,.15);
box-shadow:0 0 50px #7c3aed;
}

.btn{
padding:14px 30px;
border-radius:40px;
background:linear-gradient(45deg,#7c3aed,#2563eb);
text-decoration:none;
color:white;
font-weight:600;
display:inline-block;
}

section{
padding:90px 0;
}

.title{
font-size:35px;
text-align:center;
margin-bottom:50px;
}

.glass{
background:rgba(255,255,255,.05);
border:1px solid rgba(255,255,255,.1);
backdrop-filter:blur(20px);
border-radius:25px;
}

.skill-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

.skill-card{
padding:25px;
text-align:center;
}

.skill-card h3{
margin-bottom:10px;
}

.skill-card span{
color:#8b5cf6;
font-weight:600;
}

.edu-card,
.exp-card{
padding:25px;
margin-bottom:20px;
}

.edu-card h3,
.exp-card h3{
margin-bottom:10px;
}

.port-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:25px;
}

.port-card{
overflow:hidden;
}

.port-card img{
width:100%;
height:250px;
object-fit:cover;
}

.port-content{
padding:20px;
}

.contact-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
}

.contact-card{
padding:25px;
text-align:center;
}

.contact-card i{
font-size:30px;
margin-bottom:15px;
color:#8b5cf6;
}

footer{
padding:30px;
text-align:center;
border-top:1px solid rgba(255,255,255,.1);
margin-top:50px;
}

@media(max-width:768px){

.hero-grid{
grid-template-columns:1fr;
text-align:center;
}

.hero h1{
font-size:40px;
}

.hero-img img{
width:260px;
height:260px;
}

.menu{
display:none;
}

}

.contact-card{
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: 0.3s ease;
}

.contact-card:hover{
    transform: translateY(-5px);
}

</style>
</head>
<body>

<nav class="navbar">
<div class="container nav-content">

<div class="logo">
Riyan<span>.</span>
</div>

<div class="menu">
<a href="#about">About</a>
<a href="#skill">Skill</a>
<a href="#education">Pendidikan</a>
<a href="#experience">Pengalaman</a>
<a href="#portfolio">Portfolio</a>
<a href="#contact">Kontak</a>

<a href="login.php" class="login-btn">
Login Admin
</a>

</div>

</div>
</nav>

<section class="hero">

<div class="container hero-grid">

<div>

<h1>
Halo, Saya
<span><?= $profil['nama']; ?></span>
</h1>

<p>
<?= $profil['bio']; ?>
</p>

<a href="#portfolio" class="btn">
Lihat Portfolio
</a>

</div>

<div class="hero-img">

<img src="uploads/<?= $profil['foto']; ?>">

</div>

</div>

</section>

<section id="skill">

<div class="container">

<h2 class="title">
Skill
</h2>

<div class="skill-grid">

<?php while($s=mysqli_fetch_assoc($skill)){ ?>

<div class="glass skill-card">

<h3>
<?= $s['nama_skill']; ?>
</h3>

<span>
<?= $s['level_skill']; ?>
</span>

</div>

<?php } ?>

</div>

</div>

</section>

<section id="education">

<div class="container">

<h2 class="title">
Pendidikan
</h2>

<?php while($p=mysqli_fetch_assoc($pendidikan)){ ?>

<div class="glass edu-card">

<h3>
<?= $p['institusi']; ?>
</h3>

<p>
<?= $p['jurusan']; ?>
</p>

<p>
<?= $p['tahun_masuk']; ?>
-
<?= $p['tahun_lulus']; ?>
</p>

</div>

<?php } ?>

</div>

</section>

<section id="experience">

<div class="container">

<h2 class="title">
Pengalaman
</h2>

<?php while($e=mysqli_fetch_assoc($pengalaman)){ ?>

<div class="glass exp-card">

<h3>
<?= $e['posisi']; ?>
</h3>

<p>
<?= $e['perusahaan']; ?>
</p>

<p>
<?= $e['tahun']; ?>
</p>

<br>

<p>
<?= $e['deskripsi']; ?>
</p>

</div>

<?php } ?>

</div>

</section>

<section id="portfolio">

<div class="container">

<h2 class="title">
Portfolio Design
</h2>

<div class="port-grid">

<?php while($port=mysqli_fetch_assoc($portfolio)){ ?>

<div class="glass port-card">

<img src="uploads/<?= $port['gambar']; ?>">

<div class="port-content">

<h3>
<?= $port['judul']; ?>
</h3>

<p>
<?= $port['kategori']; ?>
</p>

<br>

<p>
<?= $port['deskripsi']; ?>
</p>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<section id="contact">

<div class="container">

<h2 class="title">
<h2>Kontak</h2>

<div class="contact-grid">

    <!-- Email -->
    <a href="mailto:ferdyr597@gmail.com" class="glass contact-card">
        <i class="fa-solid fa-envelope"></i>
        <p>ferdyr597@gmail.com</p>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/62859175393457" target="_blank" class="glass contact-card">
        <i class="fa-brands fa-whatsapp"></i>
        <p>0859175393457</p>
    </a>

    <!-- Instagram -->
    <a href="https://www.instagram.com/ryanfrdyyy?igsh=MTEwdmsxdG9ucGp5Ng==" target="_blank" class="glass contact-card">
        <i class="fa-brands fa-instagram"></i>
        <p>@ryanfrdyyy</p>
    </a>

    <!-- LinkedIn -->
    <a href="#" class="glass contact-card">
        <i class="fa-brands fa-linkedin"></i>
        <p>LinkedIn</p>
    </a>

    <!-- GitHub -->
    <a href="#" class="glass contact-card">
        <i class="fa-brands fa-github"></i>
        <p>GitHub</p>
    </a>

</div>

</div>

</div>

</section>

<footer>
© <?= date('Y'); ?> - Portofolio Riyan Ferdianto
</footer>

</body>
</html>
<?php
session_start();
include 'config/koneksi.php';

$error = '';

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM admin
         WHERE username='$username'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0)
    {
        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['admin_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];

        header("Location: admin/dashboard.php");
        exit;
    }
    else
    {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#050505;
overflow:hidden;
}

body::before{
content:'';
position:absolute;
width:450px;
height:450px;
background:#7c3aed;
border-radius:50%;
filter:blur(180px);
top:-150px;
left:-100px;
opacity:.5;
}

body::after{
content:'';
position:absolute;
width:450px;
height:450px;
background:#2563eb;
border-radius:50%;
filter:blur(180px);
bottom:-150px;
right:-100px;
opacity:.5;
}

.login-box{
position:relative;
width:420px;
padding:40px;
border-radius:25px;
background:rgba(255,255,255,.05);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.1);
box-shadow:0 0 40px rgba(0,0,0,.3);
z-index:1;
}

.login-box h1{
color:white;
text-align:center;
margin-bottom:10px;
}

.login-box p{
text-align:center;
color:#ccc;
margin-bottom:30px;
}

.input-group{
margin-bottom:20px;
}

.input-group label{
display:block;
color:white;
margin-bottom:8px;
}

.input-group input{
width:100%;
padding:14px;
border:none;
outline:none;
border-radius:12px;
background:rgba(255,255,255,.08);
color:white;
}

.input-group input::placeholder{
color:#aaa;
}

.btn-login{
width:100%;
padding:15px;
border:none;
border-radius:12px;
cursor:pointer;
font-size:15px;
font-weight:600;
color:white;
background:linear-gradient(45deg,#7c3aed,#2563eb);
}

.btn-login:hover{
opacity:.9;
}

.error{
margin-bottom:20px;
padding:12px;
border-radius:10px;
background:#ff4d4d;
color:white;
text-align:center;
}

.back{
display:block;
text-align:center;
margin-top:20px;
color:#aaa;
text-decoration:none;
}

.back:hover{
color:white;
}

</style>
</head>
<body>

<div class="login-box">

<h1>Admin Login</h1>
<p>Masuk ke Dashboard Portfolio</p>

<?php if($error != ''){ ?>
<div class="error">
<?= $error ?>
</div>
<?php } ?>

<form method="POST">

<div class="input-group">
<label>Username</label>
<input
type="text"
name="username"
placeholder="Masukkan Username"
required>
</div>

<div class="input-group">
<label>Password</label>
<input
type="password"
name="password"
placeholder="Masukkan Password"
required>
</div>

<button
type="submit"
name="login"
class="btn-login">
Masuk Dashboard
</button>

</form>

<a href="index.php" class="back">
← Kembali ke Portfolio
</a>

</div>

</body>
</html>
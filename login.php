<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet" href="assets/css/bootstrap.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    font-family: 'Poppins', sans-serif;
}

body{
    margin:0;
    overflow:hidden;
}

/* BACKGROUND */
.bg{
    position:fixed;
    width:100%;
    height:100%;
    background:url('assets/img/background.jfif') no-repeat center;
    background-size:cover;
    filter: blur(5px);
    transform: scale(1.1);
    z-index:-1;
}

.overlay{
    position:fixed;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.3);
    z-index:-1;
}

/* CONTAINER */
.container-box{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.card-login{
    width:360px;
    padding:35px;
    border-radius:20px;
    background:rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    color:white;
    animation: fadeIn 1s ease;
}

/* ANIMASI */
@keyframes fadeIn{
    from{
        opacity:0;
        transform: translateY(30px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

@keyframes zoomIn{
    from{
        transform: scale(0.3);
        opacity:0;
    }
    to{
        transform: scale(1);
        opacity:1;
    }
}

/* LOGO */
.logo-box{
    text-align:center;
    margin-bottom:20px;
}

.logo{
    width:180px; 
    animation: zoomIn 1s ease;
    filter: drop-shadow(0 5px 15px rgba(0,0,0,0.4));
}

/* INPUT */
.form-control{
    background:rgba(255,255,255,0.2);
    border:none;
    color:white;
    border-radius:10px;
    padding:12px;
}

.form-control::placeholder{
    color:#ddd;
}

.form-control:focus{
    box-shadow:0 0 10px rgba(76,175,80,0.7);
    background:rgba(255,255,255,0.3);
}

/* BUTTON */
.btn-login{
    width:100%;
    background:linear-gradient(45deg,#2e7d32,#66bb6a);
    border:none;
    padding:12px;
    border-radius:10px;
    color:white;
    font-weight:500;
    transition:0.3s;
}

.btn-login:hover{
    transform: scale(1.05);
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

/* ALERT */
.alert{
    border:none;
    border-radius:10px;
    color:white;
    padding:10px;
    margin-bottom:10px;
}

.register-text{
    text-align:center;
    margin-top:15px;
    font-size:14px;
    color:#ddd;
}

.register-text a{
    color:#a5d6a7;
    text-decoration:none;
    font-weight:500;
}
</style>

</head>
<body>

<div class="bg"></div>
<div class="overlay"></div>

<div class="container-box">

<div class="card-login">

<div class="logo-box">
    <img src="assets/img/logo.png" class="logo">
</div>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "gagal") {
        echo "<div class='alert' style='background:rgba(255,0,0,0.4)'>Login gagal!</div>";
    } else if ($_GET['pesan'] == "logout") {
        echo "<div class='alert' style='background:rgba(0,255,0,0.4)'>Logout berhasil!</div>";
    } else if ($_GET['pesan'] == "belum_login") {
        echo "<div class='alert' style='background:rgba(255,165,0,0.4)'>Harus login dulu!</div>";
    }
}
?>

<form method="POST" action="proses_login.php">

<input type="text" name="username" class="form-control" placeholder="Username" required>
<br>

<input type="password" name="password" class="form-control" placeholder="Password" required>

<br>

<button type="submit" name="login" class="btn-login">Login</button>

<p class="register-text">
    Belum punya akun? <a href="daftar.php">Daftar</a>
</p>

</form>

</div>
</div>

</body>
</html>
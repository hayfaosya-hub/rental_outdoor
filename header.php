<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rental Outdoor</title>

<!-- FIX PATH (HARUS KONSISTEN) -->
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/bootstrap.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    font-family:'Poppins', sans-serif;
}

body{
    margin:0;
}

/* NAVBAR */
.navbar{
    width:100%;
    height:70px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:10px 30px;
    background:rgba(255,255,255,0.95);
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    box-sizing:border-box;
    position:sticky;
    top:0;
    z-index:999;
}

nav{
    position:relative;
    z-index:9999;
    background:rgba(20,40,25,0.95);
    backdrop-filter: blur(10px);
}

nav ul{
    display:flex;
    gap:20px;
    align-items:center;
    margin:0;
    padding:0;
}

nav ul li{
    list-style:none;
}

nav ul li a{
    color:white;
    text-decoration:none;
}


/* LOGO */
.logo{
    height:100px;
    object-fit:contain;
}

/* MENU */
.menu a{
    margin:0 10px;
    text-decoration:none;
    color:#333;
    font-weight:500;
    transition:0.2s;
}

.menu a:hover{
    color:#2e7d32;
}

/* USER */
.user-box{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    color:#333;
}

/* LOGOUT */
.logout-btn{
    background:#e53935;
    color:white;
    padding:6px 12px;
    border-radius:8px;
    text-decoration:none;
    font-size:13px;
    transition:0.2s;
}

.logout-btn:hover{
    background:#c62828;
}
</style>

</head>

<body>

<div class="navbar">

    <!-- LOGO -->
    <img src="../assets/img/logo.png" class="logo">

    <!-- MENU -->
    <div class="menu">
        <a href="index.php"><i class="fas fa-house"></i> Beranda</a>
        <a href="alat.php"><i class="fas fa-cart-plus"></i> Sewa</a>
        <a href="keranjang.php"><i class="fas fa-cart-shopping"></i> Keranjang</a>
        <a href="profil.php"><i class="fas fa-user"></i> Profil</a>
    </div>

    <!-- USER -->
    <div class="user-box">
        <span>👤 <?= isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?></span>
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-right-from-bracket"></i> Logout
        </a>
    </div>

</div>
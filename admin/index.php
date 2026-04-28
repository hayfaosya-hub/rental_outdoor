<?php
session_start();
include '../koneksi.php';

// proteksi admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("location:../login.php?pesan=belum_login");
    exit;
}

// contoh data (nanti bisa dari database)
$total_alat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM alat"));
$tersedia   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM alat WHERE status='tersedia'"));
$disewa     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM alat WHERE status='disewa'"));

// contoh pendapatan
$pendapatan = 5700000;

// data tabel
$data = mysqli_query($koneksi, "SELECT users.username, users.email 
FROM users LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<link rel="stylesheet" href="../assets/css/bootstrap.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins', sans-serif;
    background:url('../assets/img/background.jfif') no-repeat center;
    background-size:cover;
}

/* NAVBAR */
.navbar{
    background:rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
}

.navbar-brand{
    font-weight:600;
    color:#2e7d32;
}

/* CONTAINER */
.main{
    padding:30px;
}

/* CARD */
.card-box{
    background:rgba(255,255,255,0.8);
    border-radius:15px;
    padding:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

/* STAT CARD */
.stat-card{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:15px;
    border-radius:15px;
    color:white;
}

.blue{ background:#1e88e5; }
.green{ background:#43a047; }
.red{ background:#e53935; }
.orange{ background:#fb8c00; }

.stat-card h3{
    margin:0;
}

/* TABLE */
.table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}

.search{
    margin-bottom:10px;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand">TERAS_OUTDOOR_BOJA</a>

        <div class="ms-auto">
            <span class="badge bg-success">Admin</span>
            <a href="../logout.php" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container main">

<h3>🏠 Dashboard</h3>

<!-- STAT -->
<div class="row mb-4">

    <div class="col-md-3">
        <div class="stat-card blue">
            <div>
                <small>Total Alat</small>
                <h3><?= $total_alat ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card green">
            <div>
                <small>Tersedia</small>
                <h3><?= $tersedia ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card red">
            <div>
                <small>Disewa</small>
                <h3><?= $disewa ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card orange">
            <div>
                <small>Pendapatan</small>
                <h3>Rp <?= number_format($pendapatan) ?></h3>
            </div>
        </div>
    </div>

</div>

<!-- ANALISIS -->
<div class="card-box">

<h5>Analisis Penyewaan</h5>

<input type="text" class="form-control search" placeholder="Cari...">

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Username</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php while($d = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $d['username'] ?></td>
            <td><?= $d['email'] ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>

</div>

</body>
</html>
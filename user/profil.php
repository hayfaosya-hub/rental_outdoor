<?php
session_start();
include '../header.php';
include '../koneksi.php';

if(!isset($_SESSION['id_user'])){
    header("location: ../login.php?pesan=belum_login");
    exit;
}

$id_user = $_SESSION['id_user'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
SELECT * FROM user WHERE id_user='$id_user'
"));

if(isset($_POST['update'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];

    // kalau password diisi → update, kalau kosong → tidak diubah
    if($password != ""){
        $password = md5($password);
        $query = "UPDATE user SET 
                    username='$username',
                    email='$email',
                    no_hp='$no_hp',
                    password='$password'
                  WHERE id_user='$id_user'";
    } else {
        $query = "UPDATE user SET 
                    username='$username',
                    email='$email',
                    no_hp='$no_hp'
                  WHERE id_user='$id_user'";
    }

    mysqli_query($koneksi, $query);

    $_SESSION['username'] = $username;

    echo "<script>alert('Profil berhasil diupdate!'); window.location='profil.php';</script>";
}
?>

<style>
.bg{
    position:fixed;
    inset:0;
    z-index:-2;
    background:url('../assets/img/background.jfif') no-repeat center;
    background-size:cover;
    filter: brightness(0.55);
}

.overlay{
    position:fixed;
    inset:0;
    z-index:-1;
    background: rgba(0,0,0,0.4);
}

.container-profile{
    max-width:600px;
    margin:auto;
    padding:60px 20px;
    color:white;
}

.card{
    background:rgba(20,40,25,0.85);
    backdrop-filter: blur(12px);
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

h2{
    text-align:center;
    color:#a5d6a7;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.2);
    color:white;
}

input:focus{
    outline:none;
    background:rgba(255,255,255,0.3);
}

label{
    font-size:13px;
    opacity:0.8;
}

.btn{
    width:100%;
    padding:12px;
    margin-top:15px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#2f5d3a,#3a7a4a);
    color:white;
    cursor:pointer;
    transition:0.2s;
}

.btn:hover{
    transform:scale(1.03);
}
</style>

<div class="bg"></div>
<div class="overlay"></div>

<div class="container-profile">

<div class="card">

<h2>Profil Saya</h2>

<form method="POST">

<label>Username</label>
<input type="text" name="username" value="<?= $data['username']; ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= $data['email']; ?>" required>

<label>No HP</label>
<input type="text" name="no_hp" value="<?= $data['no_hp']; ?>" required>

<label>Password (kosongkan jika tidak diubah)</label>
<input type="password" name="password" placeholder="••••••">

<button class="btn" name="update">Simpan Perubahan</button>

</form>

</div>

</div>
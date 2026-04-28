<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

// cek user di database
$query = mysqli_query($koneksi, "SELECT * FROM user 
                                WHERE username='$username' 
                                AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['role']    = $data['role'];

    // cek role
    if($data['role'] == 'admin'){
        header("location:admin/index.php");
    } else {
        header("location:user/index.php");
    }

} else {
    header("location:login.php?pesan=gagal");
}
?>
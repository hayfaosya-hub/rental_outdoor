<?php
session_start();

$id = $_GET['id'];
$nama = $_GET['nama'];
$harga = $_GET['harga'];
$gambar = $_GET['gambar'];

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* cek biar tidak dobel */
if(!isset($_SESSION['cart'][$id])){

    $_SESSION['cart'][$id] = [
        'id' => $id,
        'nama' => $nama,
        'harga' => $harga,
        'gambar' => $gambar,
        'durasi' => 1
    ];
}

header("location: keranjang.php");
exit;
?>
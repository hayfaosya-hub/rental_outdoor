<?php
session_start();

$id = $_GET['id'];

if(isset($_SESSION['cart'][$id])){
    unset($_SESSION['cart'][$id]);
}

/* reset index array biar rapi */
$_SESSION['cart'] = array_values($_SESSION['cart']);

header("location: keranjang.php");
exit;
?>
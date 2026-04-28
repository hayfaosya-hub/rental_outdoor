<?php
session_start();
include '../header.php';

if(!isset($_SESSION['id_user'])){
    header("location: ../login.php?pesan=belum_login");
    exit;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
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
    transform: scale(1.05);
}

.overlay{
    position:fixed;
    inset:0;
    z-index:-1;
    background: rgba(0,0,0,0.4);
}

/* isi halaman */
.container-page{
    position:relative;
    z-index:2;
    max-width:1100px;
    margin:auto;
    padding:40px 20px;
    color:white;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:rgba(20,35,25,0.7);
    backdrop-filter: blur(10px);
    border-radius:12px;
    overflow:hidden;
}

th, td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

th{
    background:#2f5d3a;
}

/* FIX: hanya gambar dalam keranjang */
.container-page img{
    width:70px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

/* BUTTON */
.btn{
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-weight:bold;
}

.plus{background:#2f5d3a;}
.min{background:#c62828;}
.hapus{background:#e53935;}

/* CHECKOUT */
.checkout-box{
    position:fixed;
    right:30px;
    bottom:30px;
    width:260px;
    z-index:3;

    background:rgba(20,40,25,0.85);
    backdrop-filter: blur(12px);
    border:1px solid rgba(255,255,255,0.12);
    border-radius:14px;
    padding:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    color:white;
}

.checkout-box h3{
    margin-bottom:12px;
}

.subtotal{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}

.subtotal span:last-child{
    color:#a5d6a7;
    font-weight:600;
}

.btn-checkout{
    display:block;
    text-align:center;
    background:linear-gradient(135deg,#2f5d3a,#3a7a4a);
    color:white;
    padding:10px;
    border-radius:10px;
    text-decoration:none;
    font-weight:500;
    transition:0.2s;
}

.btn-checkout:hover{
    transform:scale(1.05);
}
</style>

<div class="bg"></div>
<div class="overlay"></div>

<div class="container-page">

<h2 style="text-align:center;">Keranjang Sewa</h2>

<table>

<tr>
    <th>Gambar</th>
    <th>Nama Alat</th>
    <th>Durasi</th>
    <th>Harga/Hari</th>
    <th>Total</th>
    <th>Aksi</th>
</tr>

<?php
$total = 0;

if(empty($_SESSION['cart'])){
    echo "<tr><td colspan='6'>Keranjang kosong 😢</td></tr>";
}else{

foreach($_SESSION['cart'] as $id => $item){

    $nama = $item['nama'] ?? '-';
    $harga = $item['harga'] ?? 0;
    $durasi = $item['durasi'] ?? 1;

    $subtotal = $harga * $durasi;
    $total += $subtotal;
?>

<tr>

    <td>
        <img src="../assets/img/tendacard.jfif">
    </td>

    <td><?= htmlspecialchars($nama); ?></td>

    <td>
        <a class="btn min" href="update_durasi.php?action=min&id=<?= $id; ?>">-</a>
        <?= $durasi ?> hari
        <a class="btn plus" href="update_durasi.php?action=plus&id=<?= $id; ?>">+</a>
    </td>

    <td>Rp <?= number_format($harga); ?></td>

    <td>Rp <?= number_format($subtotal); ?></td>

    <td>
        <a class="btn hapus" href="hapus_keranjang.php?id=<?= $id; ?>">Hapus</a>
    </td>

</tr>

<?php } } ?>

</table>

</div>

<div class="checkout-box">

    <h3>Ringkasan</h3>

    <div class="subtotal">
        <span>Total</span>
        <span>Rp <?= number_format($total); ?></span>
    </div>

    <a href="checkout.php" class="btn-checkout">
        Proses Checkout
    </a>

</div>

<?php include '../footer.php'; ?>
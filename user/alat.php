<?php include '../header.php'; ?>

<style>
:root{
    --green: #2f5d3a;
    --green-soft: #7bd389;
    --text: #e8f5e9;
}

.bg{
    position:fixed;
    inset:0;
    z-index:-2;

    background:url('../assets/img/background.jfif') no-repeat center;
    background-size:cover;

    /* lebih terang + natural */
    filter: brightness(0.55) contrast(1.15) saturate(1.05);
    transform: scale(1.05);
}

.overlay{
    position:fixed;
    inset:0;
    z-index:-1;

    /* dibuat lebih soft, tidak terlalu gelap */
    background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.35),
        rgba(0,0,0,0.15),
        rgba(0,0,0,0.45)
    );
}

/* ================= CONTAINER ================= */
.container-page{
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
}

/* ================= TITLE ================= */
.page-title{
    text-align:center;
    color:white;
    margin-bottom:30px;
}

.page-title h1{
    font-size:40px;
}

.page-title p{
    color:#cfe7d6;
}

/* ================= SEARCH ================= */
.search-box{
    display:flex;
    justify-content:center;
    margin-bottom:40px;
}

.search-box input{
    width:60%;
    max-width:500px;
    padding:12px 15px;
    border:none;
    border-radius:12px;
    outline:none;
    background:rgba(255,255,255,0.95);
}

.search-box button{
    margin-left:10px;
    padding:12px 14px;
    border:none;
    border-radius:12px;
    background:#2f5d3a;
    color:white;
    cursor:pointer;
    transition:0.2s;
}

.search-box button:hover{
    background:#3a7a4a;
}

/* ================= GRID ================= */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(230px,1fr));
    gap:22px;
}

/* ================= CARD ================= */
.card{
    background:rgba(20,35,25,0.65);
    backdrop-filter: blur(10px);

    border-radius:16px;
    padding:14px;

    text-align:center;
    color:white;

    border:1px solid rgba(255,255,255,0.06);
    transition:0.25s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:140px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:8px;
}

.card h3{
    font-size:15px;
    margin-bottom:5px;
}

.card p{
    color:#cfe7d6;
    font-size:13px;
}

/* ================= BUTTON ================= */
.btn-cart{
    display:inline-flex;
    align-items:center;
    gap:6px;

    padding:9px 12px;
    margin-top:10px;

    border-radius:10px;
    background:linear-gradient(135deg,#2f5d3a,#3a7a4a);
    color:white;
    text-decoration:none;

    transition:0.2s;
}

.btn-cart:hover{
    transform:scale(1.05);
}
</style>

<div class="bg"></div>
<div class="overlay"></div>

<div class="container-page">

    <div class="page-title">
        <h1>Sewa Alat Outdoor</h1>
        <p>Cari perlengkapan sesuai kebutuhan petualanganmu</p>
    </div>

    <!-- SEARCH -->
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari alat..">
        <button onclick="searchProduct()">
            <i class="fas fa-search"></i>
        </button>
    </div>

    <!-- PRODUCT -->
    <div class="grid" id="productList">

        <div class="card">
            <img src="../assets/img/tendacard.jfif">
            <h3>Tenda Camping</h3>
            <p>Rp 50.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=1&nama=Tenda Camping&harga=50000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

        <div class="card">
            <img src="../assets/img/kompor.jfif">
            <h3>Kompor Portable</h3>
            <p>Rp 20.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=2&nama=Kompor Portable&harga=20000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

        <div class="card">
            <img src="../assets/img/jaket.jfif">
            <h3>Jaket Gunung</h3>
            <p>Rp 35.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=3&nama=Jaket Gunung&harga=35000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

        <div class="card">
            <img src="../assets/img/headlamp.jfif">
            <h3>Headlamp</h3>
            <p>Rp 10.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=4&nama=Headlamp&harga=10000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

         <div class="card">
            <img src="../assets/img/sarungtangan.jfif">
            <h3>Sarung Tangan</h3>
            <p>Rp 10.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=4&nama=Sarung Tangan&harga=10000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

         <div class="card">
            <img src="../assets/img/hydropack.jfif">
            <h3>Hydropack</h3>
            <p>Rp 25.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=4&nama=Hydropack&harga=25000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

         <div class="card">
            <img src="../assets/img/sepatu.jfif">
            <h3>Sepatu</h3>
            <p>Rp 35.000 / hari</p>
            <a class="btn-cart" href="tambah_keranjang.php?id=4&nama=Sepatu&harga=35000">
                <i class="fas fa-cart-plus"></i> Tambah
            </a>
        </div>

    </div>

</div>

<!-- SEARCH JS -->
<script>
function searchProduct(){
    let input = document.getElementById("searchInput").value.toLowerCase();
    let items = document.querySelectorAll(".card");

    items.forEach(item => {
        let name = item.querySelector("h3").innerText.toLowerCase();

        if(name.includes(input)){
            item.style.display = "block";
        }else{
            item.style.display = "none";
        }
    });
}
</script>

<?php include '../footer.php'; ?>
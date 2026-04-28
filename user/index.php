<?php include '../header.php'; ?>

<style>
/* ================= ROOT ================= */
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

/* ================= HERO ================= */
.hero{
    text-align:center;
    color:white;
    margin-bottom:50px;
}

.hero h1{
    font-size:46px;
    font-weight:700;
}

.hero p{
    color:#cfe7d6;
    font-size:15px;
}

/* ================= SECTION ================= */
.section{
    margin:60px 0;
}

.section h2{
    color:white;
    font-size:20px;
    margin-bottom:25px;
    border-left:4px solid var(--green-soft);
    padding-left:12px;
}

/* ================= BEST SELLER ================= */
.featured{
    display:flex;
    gap:30px;
    align-items:center;

    background: rgba(20,35,25,0.7);
    backdrop-filter: blur(10px);

    padding:25px;
    border-radius:20px;

    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 20px 50px rgba(0,0,0,0.4);

    transition:0.3s;
}

.featured:hover{
    transform:translateY(-6px);
}

.featured img{
    width:360px;
    height:280px;
    object-fit:cover;
    border-radius:18px;
}

.featured-content h3{
    font-size:28px;
    color:white;
    margin-bottom:10px;
}

.featured-content p{
    color:#cfe7d6;
    font-size:14px;
    line-height:1.6;
    margin-bottom:12px;
}

.price{
    color:var(--green-soft);
    font-size:18px;
    font-weight:600;
    margin-bottom:15px;
}

/* ================= BUTTON ================= */
.btn-cart{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:10px 16px;
    border-radius:12px;

    background:linear-gradient(135deg,#2f5d3a,#3a7a4a);
    color:white;
    text-decoration:none;

    transition:0.2s;
}

.btn-cart:hover{
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

/* ================= GRID ================= */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(230px,1fr));
    gap:22px;
}

/* ================= CARD ================= */
.card{
    background:rgba(20,35,25,0.6);
    backdrop-filter: blur(10px);

    padding:14px;
    border-radius:16px;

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
}

.card h3{
    font-size:15px;
    margin:8px 0;
}

.card p{
    color:#cfe7d6;
    font-size:13px;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){
    .featured{
        flex-direction:column;
        text-align:center;
    }

    .featured img{
        width:100%;
        height:220px;
    }
}
</style>

<!-- BACKGROUND -->
<div class="bg"></div>
<div class="overlay"></div>

<div class="container-page">

    <!-- HERO -->
    <div class="hero">
        <h1>Sewa Alat Outdoor</h1>
        <p>Petualangan dimulai dari perlengkapan terbaik</p>
    </div>

    <!-- BEST SELLER -->
    <div class="section">
        <h2>🔥 Best Seller</h2>

        <div class="featured">

            <img src="../assets/img/tendacard.jfif">

            <div class="featured-content">
                <h3>Tenda Camping Premium</h3>

                <p>
                    Tenda kuat, ringan, dan tahan segala cuaca.
                    Cocok untuk camping, hiking, dan petualangan alam.
                    Mudah dipasang hanya dalam beberapa menit.
                </p>

                <div class="price">Rp 50.000 / hari</div>

                <a href="tambah_keranjang.php?id=1&nama=Tenda Camping Premium&harga=50000" class="btn-cart">
                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                </a>
            </div>

        </div>
    </div>

    <!-- PRODUK LAIN -->
    <div class="section">
        <h2>⭐ Produk Lain</h2>

        <div class="grid">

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

        </div>
    </div>

</div>

<?php include '../footer.php'; ?>
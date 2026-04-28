<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.footer{
    background: linear-gradient(135deg,#d0f0c0,#e8f5e9,#c8e6c9);
    color:#2e3d2f;
    padding:70px 40px 20px;
    margin-top:100px;
    font-family: Arial, sans-serif;
}

/* GRID */
.footer-content{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(240px,1fr));
    gap:40px;
    align-items:start;
}

/* LOGO BOX */
.logo-box-footer{
    display:inline-block;
    background:transparent;   
    padding:0;                
    border-radius:0;
    box-shadow:none;          
    margin-bottom:15px;
}

.footer-logo{
    height:150px;  
    width:auto;
    display:block;
}

/* PARAGRAF */
.footer p{
    font-size:14px;
    line-height:1.6;
    color:#355e3b;
}

/* TITLE */
.footer h5{
    font-size:16px;
    margin-bottom:12px;
    font-weight:700;
    position:relative;
    color:#2e3d2f;
}

.footer h5::after{
    content:"";
    display:block;
    width:40px;
    height:3px;
    background:#7cbf7a;
    margin-top:6px;
    border-radius:5px;
}

/* MENU */
.footer-center a{
    display:block;
    color:#355e3b;
    text-decoration:none;
    margin:8px 0;
    font-size:14px;
    transition:0.3s;
}

.footer-center a:hover{
    color:#1b5e20;
    transform:translateX(8px);
}

/* SOCIAL ICON */
.social a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:42px;
    height:42px;
    font-size:20px;
    color:white;
    background:#7cbf7a;
    border-radius:50%;
    transition:0.3s;
}

.social a:hover{
    background:#E1306C;
    transform:scale(1.15);
    box-shadow:0 0 15px rgba(225,48,108,0.4);
}

/* KONTAK */
.footer-contact p{
    margin:6px 0;
    font-size:14px;
    color:#355e3b;
}

/* BOTTOM */
.footer-bottom{
    margin-top:40px;
    padding-top:15px;
    border-top:1px solid rgba(0,0,0,0.1);
    text-align:center;
    font-size:13px;
    color:#355e3b;
}
</style>

<footer class="footer">

    <div class="footer-content">

        <!-- LOGO + DESKRIPSI -->
        <div>
            <div class="logo-box-footer">
                <img src="../assets/img/logo.png" class="footer-logo">
            </div>

            <p>
                Sewa alat outdoor berkualitas untuk menemani petualanganmu 🌿<br>
                Mudah, cepat, dan terpercaya.
            </p>

            <div class="social" style="margin-top:15px;">
                <a href="https://instagram.com/USERNAME_KAMU" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>

        <!-- MENU -->
        <div class="footer-center">
            <h5>Menu</h5>
            <a href="index.php">🏠 Beranda</a>
            <a href="alat.php">⛺ Sewa Alat</a>
            <a href="keranjang.php">🛒 Keranjang</a>
            <a href="profil.php">👤 Profil</a>
        </div>

        <!-- KONTAK -->
        <div class="footer-contact">
            <h5>Kontak</h5>
            <p>📞 0881-xxx-xxx</p>
            <p>📧 terasoutdoor@gmail.com</p>
            <p>📍 Tampingan, Boja</p>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 Ruang Alam | Built with 💚 for adventure lovers
    </div>

</footer>
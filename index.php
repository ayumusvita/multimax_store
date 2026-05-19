<?php session_start(); 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimax Store</title>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<header class="navbar">
    <div class="logo">
        📱 Multimax Store
    </div>
    <nav class="nav-menu">
        <a href="index.php">Home</a>
        <a href="produk.php">Produk</a>
        <a href="keranjang.php">
            <i class="fa-solid fa-cart-shopping"></i> Keranjang
        </a>
        <a href="login.php" class="login-btn">
            <i class="fa-solid fa-user"></i> Login
        </a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1 class="hero-title">
            Upgrade Style Gadgetmu 
        </h1>

        <p class="hero-subtitle">
            Temukan aksesoris HP terbaik dengan harga hemat & kualitas premium
        </p>
        <a href="produk.php" class="btn-hero">Belanja Sekarang</a>
    </div>
</section>

<section class="produk reveal">
    <div class="produk-title-area">
    <span class="mini-badge">
        BEST SELLER
    </span>

    <h2 class="produk-header">
        Produk <span>Terlaris</span>
    </h2>

    <p class="produk-subtitle">
        Pilihan favorit customer minggu ini
    </p>
</div>

    <div class="index-container">
        <div class="card hover-card">
            <img src="images/casing.jpg">
            <h3>Casing</h3>
            <p class="price-text">Rp 25.000</p>
        </div>

        <div class="card hover-card">
            <img src="images/kabel.jpg">
            <h3>Kabel</h3>
            <p class="price-text">Rp 20.000</p>
        </div>

        <div class="card hover-card">
            <img src="images/headset.jpg">
            <h3>Headset</h3>
            <p class="price-text">Rp 35.000</p>
        </div>

        <div class="card hover-card">
            <img src="images/paket5gb.jpg">
            <h3>Paket Data 5GB</h3>
            <p class="price-text">Rp 30.000</p>
        </div>

        <div class="card hover-card">
            <img src="images/pulsa10.jpg">
            <h3>Pulsa 10K</h3>
            <p class="price-text">Rp 11.000</p>
        </div>

        <div class="card hover-card">
            <img src="images/pulsa20.jpg">
            <h3>Pulsa 20K</h3>
            <p class="price-text">Rp 21.000</p>
        </div>
    </div>
</section>

<section class="promo-section reveal">
    <div class="promo-header">
        <h2>Promo Spesial Minggu Ini</h2>
        <p>Penawaran terbatas, jangan sampai kelewatan</p>
    </div>

    <div class="promo-grid">
        <div class="promo-card">
            <span class="badge">-30%</span>
            <h3>Diskon Aksesoris</h3>
            <p>Semua casing dan kabel pilihan dapat potongan harga spesial.</p>
            <a href="produk.php">Lihat Produk →</a>
        </div>

        <div class="promo-card highlight">
            <span class="badge hot">HOT</span>
            <h3>Gratis Ongkir</h3>
            <p>Minimal belanja tertentu, langsung bebas biaya pengiriman.</p>
            <a href="produk.php">Klaim Sekarang →</a>
        </div>

        <div class="promo-card">
            <span class="badge">NEW</span>
            <h3>Produk Baru</h3>
            <p>Koleksi terbaru sudah tersedia dan siap kamu checkout.</p>
            <a href="produk.php">Cek Sekarang →</a>
        </div>
    </div>
</section>

<section class="fitur reveal">
    <div class="fitur-item">
        <i class="fa-solid fa-truck-fast"></i>
        <p>Pengiriman Cepat</p>
    </div>

    <div class="fitur-item">
        <i class="fa-solid fa-shield-halved"></i>
        <p>Aman</p>
    </div>

    <div class="fitur-item">
        <i class="fa-solid fa-tags"></i>
        <p>Harga Murah</p>
    </div>
</section>

<footer>
    <p>© 2026 Multimax Store</p>
</footer>

<script>
window.addEventListener('scroll', reveal);

function reveal(){
    let reveals = document.querySelectorAll('.reveal');

    for(let i = 0; i < reveals.length; i++){
        let windowHeight = window.innerHeight;
        let revealTop = reveals[i].getBoundingClientRect().top;
        let revealPoint = 100;

        if(revealTop < windowHeight - revealPoint){
            reveals[i].classList.add('active');
        }
    }
}
reveal();
</script>

</body>
</html>
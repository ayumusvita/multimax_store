<?php 
session_start(); 
include 'koneksi.php';
$sql = "SELECT * FROM PRODUK ORDER BY ID ASC";

$stmt = oci_parse($conn, $sql);

oci_execute($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Multimax Store</title>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <div class="logo">
        📱 Multimax Store
    </div>

    <nav class="nav-menu">

        <a href="index.php">Home</a>

        <a href="produk.php">Produk</a>

        <a href="keranjang.php">
            <i class="fa-solid fa-cart-shopping"></i>
            Keranjang
        </a>

        <a href="login.php" class="login-btn">
            <i class="fa-solid fa-user"></i>
            Login
        </a>

    </nav>

</header>

<!-- HEADER -->
<section class="produk-header reveal">

    <div class="produk-title-area">

        <span class="mini-badge">
            PRODUK TERBAIK
        </span>

        <h1 class="produk-header">
            Semua <span>Produk</span>
        </h1>

        <p class="produk-subtitle">
            Koleksi lengkap aksesoris HP, charger, headset,
            dan pulsa digital dengan harga terbaik
        </p>

    </div>

</section>

<!-- PRODUK -->
<section class="produk-page reveal">
    <div class="page-produk-grid">
        <?php while($row = oci_fetch_assoc($stmt)) { ?>
        <div class="produk-card hover-card">
            <!-- GAMBAR -->
            <img src="images/<?php echo $row['FOTO']; ?>">

            <!-- NAMA -->
            <h3 class="desc">
                <?php echo $row['NAMA_PRODUK']; ?>
            </h3>

            <!-- STOK -->
            <?php if($row['STOK'] > 5) { ?>
                <p class="stok tersedia">
                    <i class="fa-solid fa-box"></i>
                    Stok tersedia : <?php echo $row['STOK']; ?>
                </p>

            <?php } elseif($row['STOK'] > 0) { ?>
                <p class="stok sedikit">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Stok tersisa : <?php echo $row['STOK']; ?>
                </p>

            <?php } else { ?>
                <p class="stok habis">
                    <i class="fa-solid fa-circle-xmark"></i>
                    Stok habis
                </p>

            <?php } ?>
            <!-- HARGA + BUTTON -->
            <div class="bottom-produk">
                <span class="price">
                    Rp <?php echo number_format($row['HARGA'],0,',','.'); ?>
                </span>

                <?php if($row['STOK'] > 0) { ?>
                    <a href="add_cart.php?id=<?php echo $row['ID']; ?>">
                        <button class="btn-cart">
                            <i class="fa-solid fa-cart-plus"></i>
                            Tambah
                        </button>
                    </a>

                <?php } else { ?>
                    <button class="btn-cart" disabled>
                        <i class="fa-solid fa-ban"></i>
                        Habis
                    </button>
                <?php } ?>

            </div>
        </div>

        <?php } ?>

    </div>

</section>
<!-- FOOTER -->
<footer>
    <p>© 2026 Multimax Store</p>
</footer>

<!-- SCRIPT -->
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
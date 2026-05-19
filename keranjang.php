<?php 
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang - Multimax Store</title>

<link rel="stylesheet" href="style.css?v=200">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* =========================
   ANIMASI MASUK HALAMAN
========================= */
.reveal-up {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 0.6s ease forwards;
}

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================
   HEADER BACK BUTTON
========================= */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
}

.back-btn {
    background: #334155;
    color: white;
    padding: 10px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
}

.back-btn:hover {
    background: #1f2937;
}

/* =========================
   CART MODERN UI
========================= */
.cart-container {
    max-width: 1000px;
    margin: auto;
    padding: 20px;
}

.cart-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.cart-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.cart-card:hover {
    transform: translateY(-6px);
}

.cart-title {
    font-size: 18px;
    font-weight: bold;
}

.cart-price {
    color: #14b8a6;
    font-weight: bold;
    margin-top: 10px;
}

/* =========================
   QTY BUTTON
========================= */
.qty-control {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin: 10px 0;
}

/* =========================
   TOTAL BOX
========================= */
.checkout-box {
    margin-top: 30px;
    padding: 20px;
    border-radius: 16px;
    background: #f0fdfa;
    border: 1px solid #14b8a6;
    text-align: center;
}

.checkout-total {
    color: #0f766e;
    font-size: 22px;
    margin-bottom: 15px;
}

.btn-checkout {
    background: #14b8a6;
    color: white;
    padding: 14px 25px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.btn-checkout:hover {
    background: #0f766e;
}

/* =========================
   EMPTY CART MODAL
========================= */
.modal {
    display: none;
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 16px;
    text-align: center;
    animation: popUp 0.4s ease;
}

@keyframes popUp {
    from {
        transform: scale(0.7);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.modal-content i {
    font-size: 50px;
    color: #14b8a6;
    margin-bottom: 10px;
}

.modal-btn {
    margin-top: 15px;
    display: inline-block;
    padding: 10px 16px;
    background: #14b8a6;
    color: white;
    border-radius: 10px;
    text-decoration: none;
}
</style>

</head>

<body>

<!-- HEADER -->
<div class="top-bar reveal-up">
    <h2>🛒 Keranjang Belanja</h2>
    <a href="produk.php" class="back-btn">⬅ Kembali ke Produk</a>
</div>

<?php
$produk = [
    1 => ["nama"=>"Casing HP", "harga"=>25000],
    2 => ["nama"=>"Kabel Charger", "harga"=>20000],
    3 => ["nama"=>"Headset Gaming", "harga"=>35000],
    4 => ["nama"=>"Paket Data 5GB", "harga"=>30000],
    5 => ["nama"=>"Pulsa 10K", "harga"=>11000],
    6 => ["nama"=>"Pulsa 20K", "harga"=>21000],
];

$total = 0;

/* =========================
   EMPTY CART
========================= */
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
?>

<!-- MODAL -->
<div class="modal" id="emptyModal">
    <div class="modal-content">
        <i class="fa-solid fa-cart-shopping"></i>
        <h3>Keranjang Kosong</h3>
        <p>Silakan pilih produk terlebih dahulu</p>
        <a href="produk.php" class="modal-btn">Belanja Sekarang</a>
    </div>
</div>

<script>
window.onload = function() {
    document.getElementById("emptyModal").style.display = "flex";
}
</script>

<?php
exit;
}
?>

<!-- CART LIST -->
<section class="cart-container reveal-up">

<div class="cart-grid">

<?php
foreach ($_SESSION['cart'] as $id => $qty) {

    $item = $produk[$id];
    $subtotal = $item['harga'] * $qty;
    $total += $subtotal;
?>

<div class="cart-card">

    <h3 class="cart-title">
        <?= $item['nama']; ?>
    </h3>

    <div class="qty-control">
        <a href="update_qty.php?id=<?= $id ?>&action=minus">-</a>
        <b><?= $qty ?></b>
        <a href="update_qty.php?id=<?= $id ?>&action=plus">+</a>
    </div>

    <div class="cart-price">
        Rp <?= number_format($subtotal,0,',','.'); ?>
    </div>

</div>

<?php } ?>

</div>

<!-- TOTAL -->
<div class="checkout-box">

    <h2 class="checkout-total">
        Total: Rp <?= number_format($total,0,',','.'); ?>
    </h2>

    <a href="checkout.php">
        <button class="btn-checkout">
            <i class="fa-solid fa-credit-card"></i>
            Lanjut Checkout
        </button>
    </a>

</div>

</section>

</body>
</html>
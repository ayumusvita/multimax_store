<?php 
session_start();
include 'koneksi.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>
        alert('Keranjang kosong!');
        window.location='produk.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - Multimax Store</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background:#f8fafc;
    font-family: Arial;
}

.checkout-wrapper{
    max-width:650px;
    margin:auto;
    padding:30px;
}

.checkout-box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.header-checkout{
    text-align:center;
    margin-bottom:20px;
}

.header-checkout p{
    color:#64748b;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    font-weight:bold;
    display:block;
    margin-bottom:6px;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:1px solid #ddd;
}

.form-group input:focus,
.form-group textarea:focus{
    border-color:#14b8a6;
    outline:none;
}

/* PAYMENT */
.payment-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.payment-card{
    border:2px solid #e5e7eb;
    border-radius:14px;
    padding:14px;
    cursor:pointer;
    text-align:center;
    transition:0.3s;
}

.payment-card:hover{
    border-color:#14b8a6;
    transform:translateY(-3px);
}

.payment-card input{
    display:none;
}

.payment-icon{
    font-size:42px;
    color:#14b8a6;
    margin-bottom:6px;
}

.payment-title{
    font-weight:bold;
}

.payment-desc{
    font-size:11px;
    color:#64748b;
}

.btn-checkout{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#14b8a6;
    color:#fff;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
    margin-top:10px;
}

.btn-checkout:hover{
    background:#0f766e;
}
</style>

</head>

<body>

<div class="checkout-wrapper">

<div class="header-checkout">
    <h2>💳 Checkout Pesanan</h2>
    <p>Lengkapi data pengiriman</p>
</div>

<form action="proses_checkout.php" method="POST" class="checkout-box">

    <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Isi nama lengkap Anda di sini" required>
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" placeholder="Isi alamat lengkap Anda di sini" required></textarea>
    </div>

    <div class="form-group">
        <label>No HP</label>
        <input type="text" name="nohp" placeholder="Isi nomor aktif Anda di sini" required>
    </div>

    <div class="form-group">
        <label>Metode Pembayaran</label>

        <div class="payment-grid">

            <label class="payment-card">
                <input type="radio" name="payment" value="DANA" required>
                <div class="payment-icon"><i class="fa-solid fa-wallet"></i></div>
                <div class="payment-title">E-Wallet</div>
                <div class="payment-desc">DANA / OVO / dll</div>
            </label>

            <label class="payment-card">
                <input type="radio" name="payment" value="BANK">
                <div class="payment-icon"><i class="fa-solid fa-building-columns"></i></div>
                <div class="payment-title">Transfer Bank</div>
                <div class="payment-desc">ATM / Mobile Banking</div>
            </label>

        </div>
    </div>

    <div class="form-group">
        <label>Catatan</label>
        <textarea name="catatan" placeholder="Opsional..."></textarea>
    </div>

    <button type="submit" class="btn-checkout">
        Bayar Sekarang
    </button>

</form>

</div>

</body>
</html>
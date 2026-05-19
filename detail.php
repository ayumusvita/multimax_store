<?php session_start(); 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Produk</title>
<link rel="stylesheet" href="style.css?v=101">
</head>
<body>

<header class="navbar">
    <div class="logo">📱 Multimax Store</div>
</header>

<div class="detail-container">
    <div class="detail-card">
        <img src="images/casing.jpg">

        <div class="detail-info">
            <h2>Casing HP Premium</h2>
            <p class="desc">Casing anti crack, stylish dan ringan.</p>
            <span class="price">Rp 25.000</span>

            <br>
            <button class="btn-cart">Tambah ke Keranjang</button>
        </div>
    </div>
</div>

</body>
</html>
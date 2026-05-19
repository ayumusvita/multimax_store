<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// Ambil jumlah produk dan pesanan untuk ringkasan
$s1 = oci_parse($conn, "SELECT COUNT(*) FROM PRODUK"); oci_execute($s1);
$jml_produk = oci_fetch_array($s1)[0];

$s2 = oci_parse($conn, "SELECT COUNT(*) FROM PESANAN"); oci_execute($s2);
$jml_pesanan = oci_fetch_array($s2)[0];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css"> <style>
        .dashboard-cards { display: flex; gap: 20px; margin-top: 20px; }
        .card { background: #f4f4f4; padding: 20px; border-radius: 8px; flex: 1; text-align: center; border-left: 5px solid #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Dashboard Admin Multimax Store</h2>
        <p>Selamat datang, <strong>Admin</strong>! Silakan kelola toko Anda melalui menu di bawah.</p>
        
        <div class="dashboard-cards">
            <div class="card">
                <h3><?php echo $jml_produk; ?></h3>
                <p>Total Jenis Produk</p>
            </div>
            <div class="card">
                <h3><?php echo $jml_pesanan; ?></h3>
                <p>Total Pesanan Masuk</p>
            </div>
        </div>

        <div style="margin-top: 30px;">
            <a href="admin_stok.php" class="btn">Kelola Stok Produk</a>
            <a href="riwayat.php" class="btn">Lihat Pesanan</a>
            <a href="index.php" class="btn">Lihat Toko</a>
            <a href="logout.php" class="btn" style="background:red;">Logout</a>
        </div>
    </div>
</body>
</html>
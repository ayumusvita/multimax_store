<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// --- BAGIAN 1: AMBIL DATA RINGKASAN ---
$s1 = oci_parse($conn, "SELECT COUNT(*) FROM PRODUK");
oci_execute($s1);
$jml_produk = oci_fetch_array($s1)[0];

$s2 = oci_parse($conn, "SELECT COUNT(*) FROM PESANAN");
oci_execute($s2);
$jml_pesanan = oci_fetch_array($s2)[0];

$s3 = oci_parse($conn, "SELECT SUM(STOK) FROM PRODUK");
oci_execute($s3);
$total_stok = oci_fetch_array($s3)[0];

$s4 = oci_parse($conn, "SELECT SUM(TOTAL_HARGA) FROM PESANAN");
oci_execute($s4);
$total_pendapatan = oci_fetch_array($s4)[0] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimax Store - Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #14b8a6;
            --bg-body: #f8fafc;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            background-color: var(--bg-body);
            color: var(--text-dark);
            display: flex;
        }

        /* --- SIDEBAR TETAP (FIXED) --- */
        .sidebar {
            width: 260px;
            background-color: var(--white);
            height: 100vh;
            position: fixed;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 20px;
            z-index: 100;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 10px;
        }

        .nav-menu {
            display: flex; flex-direction: column; gap: 8px;
        }

        .nav-item {
            text-decoration: none;
            color: var(--text-light);
            padding: 12px 15px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
            display: flex; align-items: center; gap: 12px;
        }

        .nav-item:hover {
            background-color: #f1f5f9;
            color: var(--primary);
        }

        .nav-item.active {
            background-color: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.2);
        }

        .btn-logout-sidebar {
            margin-top: auto;
            color: #ef4444 !important;
            background-color: #fef2f2;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 260px; /* Jarak agar tidak tertutup sidebar */
            flex: 1;
            padding: 40px;
            min-height: 100vh;
        }

        /* HEADER SECTION RATA TENGAH */
        .header-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .header-section h1 {
            margin: 0;
            font-size: 36px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -1px;
        }

        .header-section p {
            color: var(--text-light);
            font-size: 16px;
            margin-top: 8px;
        }

        /* CARDS GRID */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background-color: var(--white);
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .card:hover { transform: translateY(-5px); box-shadow: 0 12px 20px rgba(0,0,0,0.05); }

        .card-icon {
            font-size: 22px;
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }

        /* Warna icon yang berbeda-beda */
        .ic-1 { background: #ccfbf1; color: #0d9488; }
        .ic-2 { background: #dbeafe; color: #2563eb; }
        .ic-3 { background: #fef9c3; color: #ca8a04; }
        .ic-4 { background: #dcfce7; color: #16a34a; }

        .card-info h3 { margin: 0; font-size: 22px; font-weight: 700; }
        .card-info p { margin: 2px 0 0; color: var(--text-light); font-size: 12px; font-weight: 600; text-transform: uppercase; }

        /* TABLE SECTION */
        .table-section {
            background-color: var(--white);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
        }

        .table-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;
        }

        .table-header h2 { font-size: 20px; margin: 0; display: flex; align-items: center; gap: 10px; }

        table { width: 100%; border-collapse: collapse; }
        table th { text-align: left; padding: 15px; background: #f8fafc; color: var(--text-light); font-size: 13px; text-transform: uppercase; }
        table td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .status-pill {
            background: #f0fdf4; color: #16a34a; padding: 4px 12px; border-radius: 20px; font-weight: 700; font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-mobile-screen-button"></i> Multimax
        </div>
        <div class="nav-menu">
            <a href="admin_dashboard.php" class="nav-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="admin_stok.php" class="nav-item"><i class="fa-solid fa-boxes-stacked"></i> Manajemen Stok</a>
            <a href="riwayat.php" class="nav-item"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Pesanan</a>
            <a href="index.php" class="nav-item"><i class="fa-solid fa-globe"></i> Lihat Toko</a>
            <a href="logout.php" class="nav-item btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout Admin</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <h1>Ringkasan Toko Anda</h1>
            <p>Halo Administrator, berikut adalah statistik performa toko hari ini, <?php echo date('d F Y'); ?>.</p>
        </div>

        <div class="cards-grid">
            <div class="card">
                <div class="card-icon ic-1"><i class="fa-solid fa-box"></i></div>
                <div class="card-info">
                    <h3><?php echo $jml_produk; ?></h3>
                    <p>Total Produk</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon ic-2"><i class="fa-solid fa-cart-shopping"></i></div>
                <div class="card-info">
                    <h3><?php echo $jml_pesanan; ?></h3>
                    <p>Total Pesanan</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon ic-3"><i class="fa-solid fa-warehouse"></i></div>
                <div class="card-info">
                    <h3><?php echo $total_stok; ?></h3>
                    <p>Unit Tersedia</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon ic-4"><i class="fa-solid fa-wallet"></i></div>
                <div class="card-info">
                    <h3><?php echo number_format($total_pendapatan / 1000, 0); ?>K</h3>
                    <p>Total Income</p>
                </div>
            </div>
        </div>

        <div class="table-section">
            <div class="table-header">
                <h2><i class="fa-solid fa-clock-rotate-left"></i> 5 Transaksi Terakhir</h2>
                <a href="riwayat.php" style="color: var(--primary); text-decoration: none; font-weight: 700; font-size: 14px;">Semua Laporan <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_new = "SELECT * FROM (SELECT * FROM PESANAN ORDER BY ID_PESANAN DESC) WHERE ROWNUM <= 5";
                    $stmt_new = oci_parse($conn, $sql_new);
                    oci_execute($stmt_new);
                    while ($row = oci_fetch_array($stmt_new, OCI_ASSOC)) {
                        echo "<tr>";
                        echo "<td><span style='font-weight:700; color:var(--primary)'>#{$row['ID_PESANAN']}</span></td>";
                        echo "<td>{$row['NAMA_PEMBELI']}</td>";
                        echo "<td><span class='status-pill'>{$row['METODE_BAYAR']}</span></td>";
                        echo "<td>Rp " . number_format($row['TOTAL_HARGA'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                    oci_free_statement($stmt_new);
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
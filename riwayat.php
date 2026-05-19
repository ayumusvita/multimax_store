<?php
session_start();
include 'koneksi.php';

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimax - Laporan Pesanan</title>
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

        /* --- SIDEBAR TETAP (Sama dengan Dashboard & Stok) --- */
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
            display: flex; align-items: center; gap: 10px;
            padding-left: 10px;
        }

        .nav-menu { display: flex; flex-direction: column; gap: 8px; }

        .nav-item {
            text-decoration: none;
            color: var(--text-light);
            padding: 12px 15px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
            display: flex; align-items: center; gap: 12px;
        }

        .nav-item:hover { background-color: #f1f5f9; color: var(--primary); }
        .nav-item.active { background-color: var(--primary); color: var(--white); box-shadow: 0 4px 12px rgba(20, 184, 166, 0.2); }

        .btn-logout-sidebar { margin-top: auto; color: #ef4444 !important; background-color: #fef2f2; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 260px;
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
            letter-spacing: -1px;
        }

        .header-section p { color: var(--text-light); margin-top: 8px; }

        /* TABLE SECTION */
        .table-section {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; }
        table th { text-align: left; padding: 15px; background: #f8fafc; color: var(--text-light); font-size: 13px; text-transform: uppercase; }
        table td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .badge-id { font-weight: 700; color: var(--primary); }
        .method-pill {
            background: #f0fdf4;
            color: #16a34a;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-mobile-screen-button"></i> Multimax
        </div>
        <div class="nav-menu">
            <a href="admin_dashboard.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="admin_stok.php" class="nav-item"><i class="fa-solid fa-boxes-stacked"></i> Manajemen Stok</a>
            <a href="riwayat.php" class="nav-item active"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Pesanan</a>
            <a href="index.php" class="nav-item"><i class="fa-solid fa-globe"></i> Lihat Toko</a>
            <a href="logout.php" class="nav-item btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout Admin</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <h1>Laporan Pesanan Pelanggan</h1>
            <p>Daftar seluruh transaksi yang masuk ke Database Multimax Store.</p>
        </div>

        <div class="table-section">
            <h4 style="margin-top:0; margin-bottom:20px;"><i class="fa-solid fa-receipt"></i> Rekapitulasi Invoice</h4>
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama Pembeli</th>
                        <th>Alamat Pengiriman</th>
                        <th>Metode Bayar</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data dari Oracle
                    $query = "SELECT * FROM PESANAN ORDER BY ID_PESANAN DESC";
                    $stmt = oci_parse($conn, $query);
                    oci_execute($stmt);

                    while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {
                        echo "<tr>";
                        echo "<td><span class='badge-id'>#{$row['ID_PESANAN']}</span></td>";
                        echo "<td>{$row['NAMA_PEMBELI']}</td>";
                        echo "<td>{$row['ALAMAT']}</td>";
                        echo "<td><span class='method-pill'>{$row['METODE_BAYAR']}</span></td>";
                        echo "<td><strong>Rp " . number_format($row['TOTAL_HARGA'], 0, ',', '.') . "</strong></td>";
                        echo "</tr>";
                    }
                    oci_free_statement($stmt);
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
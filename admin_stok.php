<?php
session_start();
include 'koneksi.php';

// 1. HALAMAN
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// 2. PROSES UPDATE/TAMBAH STOK
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $tambah = $_POST['jumlah'];

    $sql = "UPDATE PRODUK SET STOK = STOK + :jml WHERE ID = :id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':jml', $tambah);
    oci_bind_by_name($stmt, ':id', $id);

    if (oci_execute($stmt, OCI_COMMIT_ON_SUCCESS)) {
        echo "<script>alert('Stok berhasil ditambah!'); window.location='admin_stok.php';</script>";
    } else {
        $e = oci_error($stmt);
        echo "Gagal: " . $e['message'];
    }
    oci_free_statement($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimax - Manajemen Stok</title>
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

        /* --- SIDEBAR TETAP --- */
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

        /* FORM BOX */
        .form-section {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            margin-bottom: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .form-section h4 { margin-top: 0; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

        .form-group { display: flex; gap: 15px; flex-wrap: wrap; }

        input {
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            flex: 1;
            min-width: 200px;
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1); }

        .btn-update {
            padding: 12px 25px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-update:hover { background: #0d9488; transform: translateY(-2px); }

        /* TABLE */
        .table-section {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
        }

        table { width: 100%; border-collapse: collapse; }
        table th { text-align: left; padding: 15px; background: #f8fafc; color: var(--text-light); font-size: 13px; text-transform: uppercase; }
        table td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .stock-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            color: white;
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
            <a href="admin_stok.php" class="nav-item active"><i class="fa-solid fa-boxes-stacked"></i> Manajemen Stok</a>
            <a href="riwayat.php" class="nav-item"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Pesanan</a>
            <a href="index.php" class="nav-item"><i class="fa-solid fa-globe"></i> Lihat Toko</a>
            <a href="logout.php" class="nav-item btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout Admin</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <h1>Manajemen Stok Gudang</h1>
            <p>Kelola persediaan barang di sistem Database Oracle secara akurat.</p>
        </div>

        <div class="form-section">
            <h4><i class="fa-solid fa-circle-plus" style="color: var(--primary);"></i> Tambah Unit Barang</h4>
            <form method="POST" class="form-group">
                <input type="number" name="id" placeholder="ID Produk (Contoh: 1)" required min="1">
                <input type="number" name="jumlah" placeholder="Jumlah Tambahan Unit" required min="1">
                <button type="submit" name="update" class="btn-update">
                    <i class="fa-solid fa-rotate"></i> Update Stok Sekarang
                </button>
            </form>
        </div>

        <div class="table-section">
            <h4 style="margin-top:0; margin-bottom:20px;"><i class="fa-solid fa-list-check"></i> Daftar Persediaan Saat Ini</h4>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Ketersediaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ID, NAMA_PRODUK, HARGA, STOK, FOTO 
                    FROM PRODUK  ORDER BY ID ASC";
                    $stmt_list = oci_parse($conn, $query);
                    oci_execute($stmt_list);
                    while ($row = oci_fetch_array($stmt_list, OCI_ASSOC)) {
                        $warna = ($row['STOK'] < 10) ? '#ef4444' : '#14b8a6';
                        echo "<tr>";
                        echo "<td><span style='font-weight:700; color:var(--primary)'>#{$row['ID']}</span></td>";
                        echo "
                        <td>

                            <div style='display:flex; align-items:center; gap:12px;'>

                                <img 
                                    src='images/{$row['FOTO']}'

                                    style='
                                        width:45px;
                                        height:45px;
                                        object-fit:cover;
                                        border-radius:10px;
                                        border:1px solid #e2e8f0;
                                        padding:4px;
                                        background:#fff;
                                        flex-shrink:0;
                                    '
                                >

                                <span style='font-weight:600; color:#0f172a;'>
                                    {$row['NAMA_PRODUK']}
                                </span>
                            </div>
                        </td>
                        ";
                        echo "<td>Rp " . number_format($row['HARGA'], 0, ',', '.') . "</td>";
                        echo "<td><span class='stock-badge' style='background:$warna;'>{$row['STOK']} Unit</span></td>";
                        echo "</tr>";
                    }
                    oci_free_statement($stmt_list);
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $id = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    $sql = "UPDATE PRODUK SET STOK = STOK + :jml WHERE ID_PRODUK = :id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':jml', $jumlah);
    oci_bind_by_name($stmt, ':id', $id);

    if (oci_execute($stmt, OCI_COMMIT_ON_SUCCESS)) {
        echo "<script>alert('Stok Berhasil Ditambah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Update Stok</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { border: 1px solid #ccc; padding: 20px; width: 300px; }
        input { margin-bottom: 10px; width: 100%; padding: 8px; }
    </style>
</head>
<body>
    <h2>Manajemen Stok Produk</h2>
    <div class="box">
        <form method="POST">
            <label>Pilih ID Produk:</label>
            <input type="number" name="id_produk" placeholder="Contoh: 1" required>
            
            <label>Jumlah Tambah Stok:</label>
            <input type="number" name="jumlah" placeholder="Contoh: 10" required>
            
            <button type="submit" name="tambah">Update Stok Sekarang</button>
        </form>
    </div>
    <br>
    <a href="riwayat.php">Lihat Riwayat Pesanan</a>
</body>
</html>
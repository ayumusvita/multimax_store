<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Multimax Store</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="logo"><i class="fa-solid fa-mobile-screen"></i> Multimax Store</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="produk.php">Produk</a>
        <a href="login.php">Logout</a>
    </nav>
</header>

<h1 class="admin-header">Dashboard Admin</h1>
<h3 class="admin-header">Kelola Produk</h3>

<div style="text-align:center; margin-bottom:20px;">
<input type="text" id="namaProduk" placeholder="Nama Produk">
<input type="number" id="hargaProduk" placeholder="Harga">
<input type="number" id="stokProduk" placeholder="Stok">
<button onclick="tambahProduk()">Tambah Produk</button>
</div>

<table id="tabelProduk">
<tr>
<th>ID</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
<tr>
<td>1</td>
<td>Casing Handphone</td>
<td>25.000</td>
<td>20</td>
<td><button onclick="hapusProduk(this)">Hapus</button></td>
</tr>
<tr>
<td>2</td>
<td>Kabel Charger</td>
<td>20.000</td>
<td>15</td>
<td><button onclick="hapusProduk(this)">Hapus</button></td>
</tr>
</table>

<footer>
<p>© 2026 Multimax Store</p>
</footer>

<script>
function tambahProduk() {
    let nama = document.getElementById("namaProduk").value;
    let harga = document.getElementById("hargaProduk").value;
    let stok = document.getElementById("stokProduk").value;

    if(nama==="" || harga==="" || stok==="") { alert("Semua kolom harus diisi!"); return; }

    let tabel = document.getElementById("tabelProduk");
    let rowCount = tabel.rows.length;
    let row = tabel.insertRow(rowCount);

    row.insertCell(0).innerHTML = rowCount;
    row.insertCell(1).innerHTML = nama;
    row.insertCell(2).innerHTML = harga;
    row.insertCell(3).innerHTML = stok;
    row.insertCell(4).innerHTML = '<button onclick="hapusProduk(this)">Hapus</button>';

    document.getElementById("namaProduk").value = "";
    document.getElementById("hargaProduk").value = "";
    document.getElementById("stokProduk").value = "";
}

function hapusProduk(btn) {
    let row = btn.parentNode.parentNode;
    row.parentNode.removeChild(row);

    let tabel = document.getElementById("tabelProduk");
    for(let i=1; i<tabel.rows.length; i++){ tabel.rows[i].cells[0].innerHTML = i; }
}
</script>

</body>
</html>
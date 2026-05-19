<?php
session_start();
include 'koneksi.php';


$id = $_GET['id'] ?? '';

if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

header("Location: keranjang.php");
exit;
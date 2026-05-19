<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'] ?? '';
$action = $_GET['action'] ?? '';

if (!isset($_SESSION['cart'][$id])) {
    header("Location: keranjang.php");
    exit;
}

if ($action == "plus") {
    $_SESSION['cart'][$id]++;
}

if ($action == "minus") {
    $_SESSION['cart'][$id]--;

    // kalau 0, hapus otomatis
    if ($_SESSION['cart'][$id] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: keranjang.php");
exit;
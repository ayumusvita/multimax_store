<?php

// ===== KONFIGURASI ORACLE =====
$username = 'system';
$password = 'ayu18';
$database = 'localhost/freepdb1';

// ===== CONNECT =====
$conn = oci_connect($username, $password, $database, 'AL32UTF8');

// ===== CEK KONEKSI =====
if (!$conn) {
    $e = oci_error();
    die("Koneksi Gagal: " . $e['message']);
}

?>
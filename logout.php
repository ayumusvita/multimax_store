<?php
session_start();

// hapus semua session
$_SESSION = [];

// hancurkan session
session_destroy();

// redirect ke halaman login admin
header("Location: login.php");
exit;
?>
<?php
session_start();
include 'koneksi.php';

if (isset($_POST['btn_login'])) {

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT USERNAME, PASSWORD 
            FROM ADMIN 
            WHERE USERNAME = :u";

    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':u', $user);

    oci_execute($stmt);

    $row = oci_fetch_assoc($stmt);

    if ($row && $pass == $row['PASSWORD']) {

        $_SESSION['admin'] = $row['USERNAME'];

        header("Location: admin_dashboard.php");
        exit;

    } else {

        echo "<script>alert('Login gagal!');</script>";

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin - Multimax Store</title>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="login-body">

<!-- GLOW -->
<div class="glow1"></div>
<div class="glow2"></div>

<!-- HOME BUTTON -->
<a href="index.php" class="home-btn">
    <i class="fa-solid fa-house"></i>
    Home
</a>

<!-- LOGIN CARD -->
<div class="login-card">

    <!-- ICON -->
    <div class="login-icon">
        <i class="fa-solid fa-user-shield"></i>
    </div>

    <!-- TITLE -->
    <h2 class="login-title">
        Administrator
    </h2>

    <p class="login-subtitle">
        Login untuk mengakses dashboard Multimax Store
    </p>

    <!-- FORM -->
    <form method="POST">

        <!-- USERNAME -->
        <div class="input-group">

            <i class="fa-solid fa-user"></i>

            <input 
                type="text" 
                name="username" 
                placeholder="Masukkan Username"
                required
            >

        </div>

        <!-- PASSWORD -->
        <div class="input-group">

            <i class="fa-solid fa-lock"></i>

            <input 
                type="password" 
                name="password" 
                placeholder="Masukkan Password"
                required
            >

        </div>

        <!-- OPTIONS -->
        <div class="login-options">

            <label>
                <input type="checkbox">
                Ingat Saya
            </label>

            <a href="#">
                Bantuan?
            </a>

        </div>

        <!-- BUTTON -->
        <button 
            type="submit" 
            name="btn_login" 
            class="login-btn-modern"
        >

            <i class="fa-solid fa-right-to-bracket"></i>
            Login Sekarang

        </button>

    </form>

    <!-- FOOTER -->
    <div class="login-footer">

        Sistem keamanan Oracle Database aktif <br>
        © 2026 Multimax Store

    </div>

</div>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>
        alert('Keranjang kosong!');
        window.location='produk.php';
    </script>";
    exit;
}

$nama    = $_POST['nama'] ?? '';
$alamat  = $_POST['alamat'] ?? '';
$payment = $_POST['payment'] ?? '';

if ($nama == '' || $alamat == '') {
    echo "<script>
        alert('Data belum lengkap!');
        window.history.back();
    </script>";
    exit;
}

/* =========================
   TOTAL
========================= */
$total = 0;

$prices = [
    1=>25000, 2=>20000, 3=>35000,
    4=>30000, 5=>11000, 6=>21000
];

foreach ($_SESSION['cart'] as $id => $qty) {
    $total += ($prices[$id] ?? 20000) * $qty;
}
/* =========================
   KURANGI STOK PRODUK
========================= */

foreach ($_SESSION['cart'] as $id => $qty) {

    $sql_stok = "
    UPDATE PRODUK
    SET STOK = STOK - :qty
    WHERE ID = :id
    ";

    $stmt_stok = oci_parse($conn, $sql_stok);

    oci_bind_by_name($stmt_stok, ':qty', $qty);
    oci_bind_by_name($stmt_stok, ':id', $id);

    oci_execute($stmt_stok, OCI_COMMIT_ON_SUCCESS);
}

/* =========================
   SIMPAN PESANAN
========================= */
$sql = "INSERT INTO PESANAN (NAMA_PEMBELI, ALAMAT, METODE_BAYAR, TOTAL_HARGA)
        VALUES (:nm, :almt, :mtd, :ttl)";

$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ':nm', $nama);
oci_bind_by_name($stmt, ':almt', $alamat);
oci_bind_by_name($stmt, ':mtd', $payment);
oci_bind_by_name($stmt, ':ttl', $total);

oci_execute($stmt);

/* =========================
   CLEAR CART
========================= */
unset($_SESSION['cart']);

/* =========================
   PAYMENT INFO SMART
========================= */
$dana   = "082267789566";
$norek  = "1234567890 (Bank BRI/BNI/Mandiri)";

if ($payment == "DANA") {
    $info = "📱 DANA: $dana";
} else {
    $info = "💳 Transfer Bank: $norek";
}

/* =========================
   WHATSAPP
========================= */
$wa_admin = "6282267789566";

$pesan = "Halo Admin Multimax Store 👋\n\n"
    . "Saya sudah checkout:\n\n"
    . "Nama: $nama\n"
    . "Alamat: $alamat\n"
    . "Metode: $payment\n"
    . "Total: Rp " . number_format($total,0,',','.') . "\n\n"
    . "📌 DETAIL PEMBAYARAN:\n"
    . "$info\n\n"
    . "Saya akan kirim bukti pembayaran setelah transfer.";

$link_wa = "https://wa.me/$wa_admin?text=" . urlencode($pesan);
?>

<!-- =========================
     POPUP FINAL
========================= -->
<script>
window.onload = function() {

    alert(
        "🎉 Checkout Berhasil!\n\n" +
        "Total: Rp <?= number_format($total,0,',','.') ?>\n\n" +
        "📌 DETAIL PEMBAYARAN:\n" +
        "<?= $info ?>\n\n" +
        "Silakan lakukan pembayaran lalu kirim bukti ke WhatsApp admin."
    );

    let lanjut = confirm("Kirim bukti pembayaran ke WhatsApp admin sekarang?");

    if (lanjut) {
        window.location.href = "<?= $link_wa ?>";
    } else {
        window.location.href = "index.php";
    }
}
</script>
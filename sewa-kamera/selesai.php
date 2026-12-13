<?php
require 'auth.php';
require_admin();

$id_sewa = (int) $_GET['id'];
$id_alat = (int) $_GET['id_alat'];

// 1. Tandai transaksi sewa sebagai 'Selesai'
$update_sewa = "UPDATE transaksi_sewa SET status_sewa = 'Selesai' WHERE id_sewa = $id_sewa";

// 2. Kembalikan status alat menjadi 'Tersedia'
$update_alat = "UPDATE alat_fotografi SET status_alat = 'Tersedia' WHERE id_alat = $id_alat";

if (mysqli_query($conn, $update_sewa) && mysqli_query($conn, $update_alat)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyelesaikan sewa: " . mysqli_error($conn);
}
?>

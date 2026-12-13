<?php
require 'auth.php';
require_login();

$id_sewa = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
$id_sewa = $id_sewa !== false && $id_sewa !== null ? $id_sewa : 0;

$stmt = mysqli_prepare($conn, "SELECT t.*, a.nama_alat, a.kategori, a.harga_per_hari FROM transaksi_sewa t JOIN alat_fotografi a ON a.id_alat = t.id_alat WHERE t.id_sewa = ? AND (t.id_user = ? OR ? = 1)");
$id_user = (int) $_SESSION['user']['id_user'];
$admin_flag = is_admin() ? 1 : 0;

if (!$stmt) {
    http_response_code(500);
    exit('Gagal menyiapkan data bukti booking.');
}

mysqli_stmt_bind_param($stmt, 'iii', $id_sewa, $id_user, $admin_flag);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit('Gagal mengambil data bukti booking.');
}

$result = mysqli_stmt_get_result($stmt);
$booking = $result ? mysqli_fetch_assoc($result) : false;
if (!$booking) { http_response_code(404); exit('Bukti booking tidak ditemukan.'); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Bukti Booking #<?= e($booking['id_sewa']); ?> - LensaPro Rental</title><link rel="stylesheet" href="style.css"></head>
<body><header class="site-header compact"><div class="container topbar"><a href="index.php" class="brand"><span class="brand-mark" aria-hidden="true">◉</span><div><h1>Lensa<span>Pro</span> Rental</h1></div></a><div class="nav-actions"><a href="index.php" class="btn btn-secondary btn-sm">Dashboard</a><a href="logout.php" class="btn btn-secondary btn-sm">Keluar</a></div></div></header>
<main class="container form-page"><section class="card invoice-card"><div class="invoice-head"><div><p class="eyebrow">BUKTI BOOKING</p><h2>#<?= e($booking['id_sewa']); ?></h2></div><span class="badge <?= $booking['status_sewa'] === 'Aktif' ? 'badge-tersedia' : 'badge-disewa'; ?>"><?= e($booking['status_sewa']); ?></span></div>
<div class="invoice-body"><div class="invoice-grid"><div><span class="label-muted">Pelanggan</span><strong><?= e($booking['nama_penyewa']); ?></strong></div><div><span class="label-muted">No. HP</span><strong><?= e($booking['no_hp']); ?></strong></div><div><span class="label-muted">Tanggal mulai</span><strong><?= e($booking['tanggal_sewa']); ?></strong></div><div><span class="label-muted">Durasi</span><strong><?= e($booking['lama_hari']); ?> hari</strong></div></div>
<div class="invoice-item"><div><strong><?= e($booking['nama_alat']); ?></strong><span class="cell-sub"><?= e($booking['kategori']); ?></span></div><div class="price">Rp <?= number_format($booking['harga_per_hari'], 0, ',', '.'); ?> × <?= e($booking['lama_hari']); ?> hari</div></div>
<div class="invoice-total"><span>Total harga</span><strong>Rp <?= number_format($booking['total_biaya'], 0, ',', '.'); ?></strong></div>
<div class="form-actions no-print"><button class="btn btn-primary" onclick="window.print()">Cetak Bukti</button><a class="btn btn-light" href="index.php">Kembali</a></div></div></section></main></body></html>

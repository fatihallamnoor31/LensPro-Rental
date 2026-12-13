<?php
require 'auth.php';
require_login();

// 1. Query mengambil semua data alat fotografi
$query_alat = "SELECT * FROM alat_fotografi ORDER BY id_alat DESC";
$result_alat = mysqli_query($conn, $query_alat);

// 2. Query JOIN untuk menampilkan daftar sewa aktif beserta nama alatnya
$filter_sewa = is_admin() ? '' : " AND transaksi_sewa.id_user = " . (int) $_SESSION['user']['id_user'];
$query_sewa = "SELECT transaksi_sewa.*, alat_fotografi.nama_alat, alat_fotografi.kategori
               FROM transaksi_sewa
               JOIN alat_fotografi ON transaksi_sewa.id_alat = alat_fotografi.id_alat
               WHERE transaksi_sewa.status_sewa = 'Aktif'
               $filter_sewa
               ORDER BY transaksi_sewa.id_sewa DESC";
$result_sewa = mysqli_query($conn, $query_sewa);

// 3. Ringkasan statistik (dihitung dari hasil query yang sama, tanpa query baru)
$semua_alat    = [];
$total_unit    = 0;
$unit_tersedia = 0;
$unit_disewa   = 0;
while ($row = mysqli_fetch_assoc($result_alat)) {
    $semua_alat[] = $row;
    $total_unit++;
    if ($row['status_alat'] === 'Tersedia') {
        $unit_tersedia++;
    } else {
        $unit_disewa++;
    }
}
$sewa_aktif = mysqli_num_rows($result_sewa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LensaPro Rental - Sistem Sewa Kamera & Peralatan Fotografi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container topbar">
        <a href="index.php" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.2"/><path d="M12 3l3.2 5.5M20.2 8.2h-6.4M20.2 15.8l-3.2-5.5M12 21l-3.2-5.5M3.8 15.8h6.4M3.8 8.2l3.2 5.5"/></svg>
            </span>
            <div>
                <h1>Lensa<span>Pro</span> Rental</h1>
                <p>Katalog dan pencatatan penyewaan peralatan fotografi</p>
            </div>
        </a>
        <div class="nav-actions">
            <?php if (is_admin()): ?><a href="tambah_alat.php" class="btn btn-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Unit Alat
            </a><?php endif; ?>
            <a href="sewa.php" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Catat Sewa Baru
            </a>
            <a href="logout.php" class="btn btn-secondary">Keluar (<?= e($_SESSION['user']['username']); ?>)</a>
        </div>
    </div>
</header>

<main class="container main has-stats">

    <!-- RINGKASAN STATISTIK -->
    <section class="stats" aria-label="Ringkasan">
        <div class="stat-card">
            <div class="stat-icon blue" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l1.5-2h7L17 8h3a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13" r="3.5"/></svg>
            </div>
            <div>
                <div class="stat-value"><?= $total_unit; ?></div>
                <div class="stat-label">Total unit alat</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.8"/></svg>
            </div>
            <div>
                <div class="stat-value"><?= $unit_tersedia; ?></div>
                <div class="stat-label">Unit tersedia</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </div>
            <div>
                <div class="stat-value"><?= $unit_disewa; ?></div>
                <div class="stat-label">Sedang disewa</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 11h6M9 15h4"/></svg>
            </div>
            <div>
                <div class="stat-value"><?= $sewa_aktif; ?></div>
                <div class="stat-label">Transaksi sewa aktif</div>
            </div>
        </div>
    </section>

    <!-- BAGIAN 1: DAFTAR SEWA YANG SEDANG AKTIF -->
    <section class="card">
        <div class="card-header">
            <div>
                <h2>Daftar Penyewaan Aktif</h2>
                <p>Alat yang saat ini sedang dipinjam pelanggan</p>
            </div>
            <span class="count-pill"><?= $sewa_aktif; ?> aktif</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penyewa</th>
                        <th>No. HP</th>
                        <th>Unit Disewa</th>
                        <th>Tgl Sewa</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_sewa) > 0): ?>
                        <?php $no = 1; while ($sewa = mysqli_fetch_assoc($result_sewa)): ?>
                            <tr>
                                <td data-label="No"><?= $no++; ?></td>
                                <td data-label="Penyewa"><span class="cell-title"><?= htmlspecialchars($sewa['nama_penyewa']); ?></span></td>
                                <td data-label="No. HP"><?= htmlspecialchars($sewa['no_hp']); ?></td>
                                <td data-label="Unit">
                                    <span class="cell-title"><?= htmlspecialchars($sewa['nama_alat']); ?></span>
                                    <span class="cell-sub"><?= htmlspecialchars($sewa['kategori']); ?></span>
                                </td>
                                <td data-label="Tgl Sewa"><?= $sewa['tanggal_sewa']; ?></td>
                                <td data-label="Durasi"><?= $sewa['lama_hari']; ?> hari</td>
                                <td data-label="Total" class="price price-total">Rp <?= number_format($sewa['total_biaya'], 0, ',', '.'); ?></td>
                                <td data-label="Aksi">
                                    <?php if (is_admin()): ?><a href="selesai.php?id=<?= $sewa['id_sewa']; ?>&id_alat=<?= $sewa['id_alat']; ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Tandai alat sudah dikembalikan?')">
                                       Selesaikan Sewa
                                    </a><?php else: ?><a href="bukti_booking.php?id=<?= $sewa['id_sewa']; ?>" class="btn btn-light btn-sm">Lihat Bukti</a><?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty">Belum ada transaksi sewa yang aktif. Klik "Catat Sewa Baru" untuk memulai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- BAGIAN 2: KATALOG UNIT KAMERA & LENSA -->
    <section class="card">
        <div class="card-header">
            <div>
                <h2>Katalog Unit Fotografi</h2>
                <p>Seluruh kamera, lensa, dan aksesoris yang tersedia di sistem</p>
            </div>
            <span class="count-pill"><?= $total_unit; ?> unit</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Tarif / Hari</th>
                        <th>Kelengkapan / Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_unit > 0): ?>
                        <?php $no = 1; foreach ($semua_alat as $alat): ?>
                            <tr>
                                <td data-label="No"><?= $no++; ?></td>
                                <td data-label="Nama Alat"><span class="cell-title"><?= htmlspecialchars($alat['nama_alat']); ?></span></td>
                                <td data-label="Kategori"><span class="chip"><?= htmlspecialchars($alat['kategori']); ?></span></td>
                                <td data-label="Tarif" class="price">Rp <?= number_format($alat['harga_per_hari'], 0, ',', '.'); ?> <small>/ hari</small></td>
                                <td data-label="Keterangan" class="cell-note"><?= htmlspecialchars($alat['keterangan']); ?></td>
                                <td data-label="Status">
                                    <?php if ($alat['status_alat'] === 'Tersedia'): ?>
                                        <span class="badge badge-tersedia">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge badge-disewa">Disewa</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Aksi">
                                    <div class="aksi-group">
                                        <?php if (is_admin()): ?><a href="edit_alat.php?id=<?= $alat['id_alat']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus_alat.php?id=<?= $alat['id_alat']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus unit ini?')">Hapus</a><?php else: ?><a href="sewa.php" class="btn btn-primary btn-sm" <?= $alat['status_alat'] !== 'Tersedia' ? 'aria-disabled="true" tabindex="-1"' : ''; ?>>Booking</a><?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty">Katalog masih kosong. Klik "Tambah Unit Alat" untuk menambahkan unit pertama.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>
</body>
</html>

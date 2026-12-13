<?php
require 'auth.php';
require_login();

// Ambil hanya alat yang statusnya 'Tersedia'
$alat_tersedia = mysqli_query($conn, "SELECT * FROM alat_fotografi WHERE status_alat = 'Tersedia' ORDER BY nama_alat ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user      = (int) $_SESSION['user']['id_user'];
    $id_alat      = (int) $_POST['id_alat'];
    $nama_penyewa = mysqli_real_escape_string($conn, trim($_POST['nama_penyewa']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $tanggal_sewa = mysqli_real_escape_string($conn, $_POST['tanggal_sewa']);
    $lama_hari    = max(1, (int) $_POST['lama_hari']);

    // Ambil harga_per_hari dari database untuk menghitung total biaya
    $cek_alat = mysqli_query($conn, "SELECT harga_per_hari FROM alat_fotografi WHERE id_alat = $id_alat AND status_alat = 'Tersedia'");
    $data_alat = mysqli_fetch_assoc($cek_alat);
    $total_biaya = $data_alat['harga_per_hari'] * $lama_hari;

    // 1. Simpan transaksi baru ke tabel transaksi_sewa
    if (!$data_alat) {
        exit('Unit tidak tersedia. Silakan kembali dan pilih unit lain.');
    }
    $insert_sewa = "INSERT INTO transaksi_sewa (id_alat, id_user, nama_penyewa, no_hp, tanggal_sewa, lama_hari, total_biaya, status_sewa)
                    VALUES ($id_alat, $id_user, '$nama_penyewa', '$no_hp', '$tanggal_sewa', $lama_hari, $total_biaya, 'Aktif')";

    // 2. Ubah status alat di tabel alat_fotografi menjadi 'Disewa'
    $update_alat = "UPDATE alat_fotografi SET status_alat = 'Disewa' WHERE id_alat = $id_alat";

    if (mysqli_query($conn, $insert_sewa)) {
        // Ambil ID tepat setelah INSERT, sebelum query lain mengubah nilai insert_id.
        $id_sewa = mysqli_insert_id($conn);

        if ($id_sewa > 0 && mysqli_query($conn, $update_alat)) {
            header("Location: bukti_booking.php?id=" . $id_sewa);
            exit;
        }
    }

    echo "Gagal mencatat transaksi: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Sewa Baru - LensaPro Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header compact">
    <div class="container topbar">
        <a href="index.php" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.2"/><path d="M12 3l3.2 5.5M20.2 8.2h-6.4M20.2 15.8l-3.2-5.5M12 21l-3.2-5.5M3.8 15.8h6.4M3.8 8.2l3.2 5.5"/></svg>
            </span>
            <div><h1>Lensa<span>Pro</span> Rental</h1></div>
        </a>
        <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke dashboard</a>
    </div>
</header>

<main class="container form-page">
    <section class="card form-card">
        <div class="form-head">
            <h2>Catat Penyewaan Kamera / Lensa</h2>
            <p>Hanya unit berstatus Tersedia yang bisa dipilih.</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <label for="id_alat">Pilih Unit Tersedia</label>
                <select id="id_alat" name="id_alat" required>
                    <option value="" data-harga="0">-- Pilih Kamera / Lensa --</option>
                    <?php while ($row = mysqli_fetch_assoc($alat_tersedia)): ?>
                        <option value="<?= $row['id_alat']; ?>" data-harga="<?= (float) $row['harga_per_hari']; ?>">
                            <?= htmlspecialchars($row['nama_alat']); ?> (Rp <?= number_format($row['harga_per_hari'], 0, ',', '.'); ?>/hari)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nama_penyewa">Nama Penyewa</label>
                    <input type="text" id="nama_penyewa" name="nama_penyewa" placeholder="Nama lengkap penyewa" required>
                </div>
                <div class="form-group">
                    <label for="no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_sewa">Tanggal Mulai Sewa</label>
                    <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lama_hari">Lama Sewa (Hari)</label>
                    <input type="number" id="lama_hari" name="lama_hari" min="1" value="1" required>
                </div>
            </div>

            <div class="estimate">
                <span>Perkiraan total biaya</span>
                <strong id="estimasi">Rp 0</strong>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Proses Sewa</button>
                <a href="index.php" class="btn btn-light">Batal</a>
            </div>
        </form>
    </section>
</main>

<script>
// Hanya tampilan: estimasi total. Perhitungan resmi tetap dilakukan di server (sewa.php).
(function () {
    var pilih  = document.getElementById('id_alat');
    var hari   = document.getElementById('lama_hari');
    var output = document.getElementById('estimasi');

    function hitung() {
        var harga = parseFloat(pilih.options[pilih.selectedIndex].getAttribute('data-harga')) || 0;
        var lama  = parseInt(hari.value, 10) || 0;
        output.textContent = 'Rp ' + (harga * lama).toLocaleString('id-ID');
    }

    pilih.addEventListener('change', hitung);
    hari.addEventListener('input', hitung);
    hitung();
})();
</script>
</body>
</html>

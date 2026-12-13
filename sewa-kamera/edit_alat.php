<?php
require 'auth.php';
require_admin();

$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM alat_fotografi WHERE id_alat = $id");
$alat = mysqli_fetch_assoc($result);

if (!$alat) {
    die("Data alat tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat      = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kategori       = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_per_hari = (float) $_POST['harga_per_hari'];
    $status_alat    = mysqli_real_escape_string($conn, $_POST['status_alat']);
    $keterangan     = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "UPDATE alat_fotografi SET
                nama_alat = '$nama_alat',
                kategori = '$kategori',
                harga_per_hari = '$harga_per_hari',
                status_alat = '$status_alat',
                keterangan = '$keterangan'
              WHERE id_alat = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Unit Alat - LensaPro Rental</title>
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
            <h2>Edit Unit Fotografi</h2>
            <p>Perbarui data untuk <strong><?= htmlspecialchars($alat['nama_alat']); ?></strong>.</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <label for="nama_alat">Nama Alat</label>
                <input type="text" id="nama_alat" name="nama_alat" value="<?= htmlspecialchars($alat['nama_alat']); ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="Kamera" <?= $alat['kategori'] === 'Kamera' ? 'selected' : ''; ?>>Kamera</option>
                        <option value="Lensa" <?= $alat['kategori'] === 'Lensa' ? 'selected' : ''; ?>>Lensa</option>
                        <option value="Aksesoris" <?= $alat['kategori'] === 'Aksesoris' ? 'selected' : ''; ?>>Aksesoris</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status_alat">Status Unit</label>
                    <select id="status_alat" name="status_alat" required>
                        <option value="Tersedia" <?= $alat['status_alat'] === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                        <option value="Disewa" <?= $alat['status_alat'] === 'Disewa' ? 'selected' : ''; ?>>Disewa</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="harga_per_hari">Harga Sewa per Hari (Rp)</label>
                <input type="number" id="harga_per_hari" name="harga_per_hari" value="<?= $alat['harga_per_hari']; ?>" required>
            </div>
            <div class="form-group">
                <label for="keterangan">Kelengkapan / Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3"><?= htmlspecialchars($alat['keterangan']); ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-light">Batal</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>

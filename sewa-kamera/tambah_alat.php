<?php
require 'auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat      = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kategori       = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_per_hari = (float) $_POST['harga_per_hari'];
    $keterangan     = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "INSERT INTO alat_fotografi (nama_alat, kategori, harga_per_hari, status_alat, keterangan)
              VALUES ('$nama_alat', '$kategori', '$harga_per_hari', 'Tersedia', '$keterangan')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Unit Alat - LensaPro Rental</title>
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
            <h2>Tambah Unit Fotografi Baru</h2>
            <p>Unit baru otomatis berstatus Tersedia dan langsung muncul di katalog.</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <label for="nama_alat">Nama Alat / Kamera / Lensa</label>
                <input type="text" id="nama_alat" name="nama_alat" placeholder="Contoh: Fujifilm X-S10 Body Only" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="Kamera">Kamera</option>
                        <option value="Lensa">Lensa</option>
                        <option value="Aksesoris">Aksesoris</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="harga_per_hari">Harga Sewa per Hari (Rp)</label>
                    <input type="number" id="harga_per_hari" name="harga_per_hari" min="1000" placeholder="Contoh: 150000" required>
                </div>
            </div>
            <div class="form-group">
                <label for="keterangan">Kelengkapan / Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3" placeholder="Contoh: Termasuk 2 baterai, charger, dan tas"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Unit</button>
                <a href="index.php" class="btn btn-light">Batal</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>

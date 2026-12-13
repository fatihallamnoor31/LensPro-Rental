<?php
require 'auth.php';
require_admin();

$id = (int) $_GET['id'];
$query = "DELETE FROM alat_fotografi WHERE id_alat = $id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
    exit;
} else {
    echo "<script>
            alert('Unit tidak bisa dihapus karena sudah tercatat pada riwayat transaksi sewa.');
            window.location.href = 'index.php';
          </script>";
}
?>

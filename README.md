# 📸 LensaPro Rental — Sistem Sewa Kamera & Peralatan Fotografi

Aplikasi web manajemen penyewaan kamera, lensa, dan aksesoris fotografi berbasis **PHP Native** dan **MySQL/MariaDB**. Proyek ini dirancang dengan antarmuka modern yang responsif serta mendukung pemisahan hak akses antara **Admin** dan **Pelanggan**. 🚀

---

## ✨ Fitur Utama

* 🔐 **Autentikasi Multi-Role (`login.php` & `logout.php`):**
  * 🛠️ **Admin:** Mengelola katalog inventaris kamera/lensa (Tambah, Edit, Hapus), memantau penyewaan aktif, serta mengonfirmasi pengembalian alat (*Selesaikan Sewa*).
  * 👤 **Pelanggan:** Melihat ketersediaan unit secara *real-time*, melakukan pemesanan sewa, dan mencetak bukti reservasi.
* 📦 **Manajemen Inventaris CRUD (`tambah_alat.php`, `edit_alat.php`, `hapus_alat.php`):** Mengatur data unit, kategori (`Kamera`, `Lensa`, `Aksesoris`), tarif sewa harian, dan kelengkapan paket.
* 🔄 **Transaksi & Status Otomatis (`sewa.php` & `selesai.php`):** Status unit otomatis berubah menjadi `Disewa` saat transaksi dicatat dan kembali menjadi `Tersedia` saat penyewaan diselesaikan.
* 🧾 **Bukti Booking / Invoice Siap Cetak (`bukti_booking.php`):** Menghasilkan nota pemesanan otomatis lengkap dengan rincian tarif, durasi hari, total biaya, dan dukungan cetak/PDF (`window.print()`).
* 📊 **Dashboard Ringkasan Statistik (`index.php`):** Menampilkan jumlah total unit, unit tersedia, unit sedang disewa, dan transaksi aktif secara langsung.

---

## 📂 Struktur Direktori Proyek

```text
sewa-kamera/
├── 🗄️ database.sql         # Skema database, relasi tabel, dan data awal (dummy)
├── 🔌 koneksi.php          # Konfigurasi koneksi PHP ke server MySQL/MariaDB
├── 🎨 style.css            # Stylesheet utama antarmuka aplikasi
├── 🏠 index.php            # Halaman utama dashboard, statistik, dan katalog unit
├── 🔐 login.php            # Halaman autentikasi pengguna (Admin & Pelanggan)
├── 🚪 logout.php           # Penghapusan sesi login pengguna
├── ➕ tambah_alat.php      # Form penambahan unit kamera/lensa baru (CREATE)
├── ✏️ edit_alat.php        # Form pembaruan data & status unit (UPDATE)
├── 🗑️ hapus_alat.php       # Proses penghapusan unit dari katalog (DELETE)
├── 📝 sewa.php             # Form transaksi penyewaan baru
├── ✅ selesai.php          # Proses pengembalian alat & penyelesaian transaksi
└── 🧾 bukti_booking.php    # Halaman nota/invoice bukti penyewaan

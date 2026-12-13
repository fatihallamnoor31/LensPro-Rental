<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/koneksi.php';

// Migrasi ringan agar instalasi lama tetap bisa masuk sebelum database.sql
// dijalankan secara manual. Semua operasi bersifat idempotent.
function ensure_auth_schema(): void
{
    global $conn;

    $create_users = "CREATE TABLE IF NOT EXISTS users (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'pelanggan') NOT NULL DEFAULT 'pelanggan',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB";
    mysqli_query($conn, $create_users);

    $admin_hash = '$2y$10$sMfJCdV05ovYZfTdXap/gOLypcN3aw/IMKcMZzEhBNOmmwz.ncGvC';
    $customer_hash = '$2y$10$wwRRWgLz37X/YjWDS86PweYah/nqHuZekEz7tYFvrZNf8d9f8BnVC';
    $stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?), (?, ?, ?)');
    $admin = 'admin';
    $customer = 'pelanggan';
    $admin_role = 'admin';
    $customer_role = 'pelanggan';
    mysqli_stmt_bind_param($stmt, 'ssssss', $admin, $admin_hash, $admin_role, $customer, $customer_hash, $customer_role);
    mysqli_stmt_execute($stmt);

    $column_check = mysqli_query($conn, "SHOW COLUMNS FROM transaksi_sewa LIKE 'id_user'");
    if (mysqli_num_rows($column_check) === 0) {
        mysqli_query($conn, 'ALTER TABLE transaksi_sewa ADD COLUMN id_user INT NULL AFTER id_alat');
        mysqli_query($conn, "UPDATE transaksi_sewa SET id_user = (SELECT id_user FROM users WHERE username = 'pelanggan') WHERE id_user IS NULL");
    }
}

ensure_auth_schema();

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function user_is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function require_login(): void
{
    if (!user_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Akses hanya untuk admin.');
    }
}

function is_admin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'admin';
}

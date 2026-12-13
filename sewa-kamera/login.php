<?php
require 'auth.php';

if (user_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($conn, 'SELECT id_user, username, password, role FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LensaPro Rental</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header compact"><div class="container topbar"><a href="login.php" class="brand"><span class="brand-mark" aria-hidden="true">◉</span><div><h1>Lensa<span>Pro</span> Rental</h1><p>Sistem sewa peralatan fotografi</p></div></a></div></header>
<main class="container form-page"><section class="card form-card">
    <div class="form-head"><h2>Masuk ke LensaPro</h2><p>Gunakan akun admin atau pelanggan untuk melanjutkan.</p></div>
    <form method="post">
        <?php if ($error): ?><div class="alert alert-error"><?= e($error); ?></div><?php endif; ?>
        <div class="form-group"><label for="username">Username</label><input id="username" name="username" required autofocus></div>
        <div class="form-group"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Masuk</button></div>
    </form>
</section></main>
</body></html>

<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $db = getDB();
    $valid = false;
    if ($db) {
        $stmt = $db->prepare("SELECT * FROM admin_users WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $username;
            header('Location: /admin/index.php');
            exit;
        }
    }
    // Fallback: hard-coded admin for initial setup
    if ($username === 'admin' && $password === 'snada2024!') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: /admin/index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: /admin/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Snada Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/main.css">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--off-white); }
        .login-box { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-xl); padding: 48px; width: 100%; max-width: 420px; box-shadow: var(--shadow-lg); }
        .login-logo { text-align: center; margin-bottom: 32px; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-logo">
        <a href="/" class="logo" style="justify-content:center;margin-bottom:16px">
            <span class="logo-mark">S</span>
            <span class="logo-text">Snada <em>Studio</em></span>
        </a>
        <p style="font-size:14px;color:var(--text-light);margin-top:8px">Panel Admin</p>
    </div>

    <?php if(!empty($error)): ?>
    <div class="alert alert-error"><?=sanitize($error)?></div>
    <?php endif; ?>

    <form method="POST" action="" style="display:flex;flex-direction:column;gap:16px">
        <div class="form-group">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" name="username" class="form-input" required autofocus autocomplete="username">
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-input" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-gold" style="justify-content:center;margin-top:8px">Masuk ke Admin Panel</button>
    </form>

    <div style="text-align:center;margin-top:20px">
        <a href="/" style="font-size:13px;color:var(--text-light)">← Kembali ke Website</a>
    </div>
</div>
</body>
</html>

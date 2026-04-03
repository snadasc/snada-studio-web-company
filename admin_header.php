<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? sanitize($page_title) . ' — Admin Snada Studio' : 'Admin Snada Studio' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/responsive.css">
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <nav class="admin-sidebar" aria-label="Admin navigation">
        <div class="admin-sidebar-logo">
            <a href="/admin/index.php" class="logo">
                <span class="logo-mark">S</span>
                <span class="logo-text" style="color:var(--white)">Snada <em style="color:var(--teal)">Admin</em></span>
            </a>
        </div>
        <?php $p = isset($admin_page) ? $admin_page : ''; ?>
        <a href="/admin/index.php" class="admin-nav-link <?= $p==='dashboard'?'active':'' ?>">📊 Dashboard</a>
        <a href="/admin/portfolio.php" class="admin-nav-link <?= $p==='portfolio'?'active':'' ?>">🗂️ Portofolio</a>
        <a href="/admin/portfolio_add.php" class="admin-nav-link" style="padding-left:36px;font-size:13px">+ Tambah</a>
        <a href="/admin/blog.php" class="admin-nav-link <?= $p==='blog'?'active':'' ?>">📝 Blog</a>
        <a href="/admin/blog_add.php" class="admin-nav-link" style="padding-left:36px;font-size:13px">+ Tambah</a>
        <a href="/admin/konsultasi.php" class="admin-nav-link <?= $p==='konsultasi'?'active':'' ?>">📬 Konsultasi</a>
        <a href="/admin/settings.php" class="admin-nav-link <?= $p==='settings'?'active':'' ?>">⚙️ Pengaturan</a>
        <div style="position:absolute;bottom:0;left:0;right:0;padding:20px;border-top:1px solid rgba(255,255,255,.1)">
            <a href="/" target="_blank" class="admin-nav-link" style="font-size:13px">🌐 Lihat Website</a>
            <a href="/admin/logout.php" class="admin-nav-link" style="font-size:13px;color:rgba(255,100,100,.7)">🚪 Keluar</a>
        </div>
    </nav>
    <!-- Main Content -->
    <main class="admin-content">

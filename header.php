<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$page_title = isset($page_title) ? $page_title . ' — Snada Studio' : 'Snada Studio — Infrastruktur Penerbitan Akademik';
$page_desc = isset($page_desc) ? $page_desc : 'Snada Studio adalah spesialis setup OJS, indeksasi DOAJ, Sinta, Scopus, dan infrastruktur penerbitan akademik profesional.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= sanitize($page_desc) ?>">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/responsive.css">
</head>
<body>

<header class="site-header" id="site-header">
    <div class="header-inner container">
        <a href="/" class="logo" aria-label="Snada Studio">
            <span class="logo-mark">S</span>
            <span class="logo-text">Snada <em>Studio</em></span>
        </a>

        <nav class="main-nav-desktop" aria-label="Navigasi utama">
            <a href="/" class="nav-link <?= ($current_page === 'index') ? 'active' : '' ?>">Beranda</a>
            <a href="/layanan.php" class="nav-link <?= ($current_page === 'layanan') ? 'active' : '' ?>">Layanan</a>
            <a href="/portofolio.php" class="nav-link <?= ($current_page === 'portofolio') ? 'active' : '' ?>">Portofolio</a>
            <a href="/blog.php" class="nav-link <?= ($current_page === 'blog') ? 'active' : '' ?>">Blog</a>
            <a href="/tentang.php" class="nav-link <?= ($current_page === 'tentang') ? 'active' : '' ?>">Tentang</a>
        </nav>

        <a href="/konsultasi.php" class="btn btn-gold header-cta-btn">Konsultasi Gratis</a>

        <button class="hamburger-btn" id="hamburger-btn" aria-label="Buka menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<div class="mobile-nav-overlay" id="mobile-nav-overlay"></div>
<nav class="mobile-nav" id="mobile-nav" aria-label="Navigasi mobile">
    <div class="mobile-nav-header">
        <a href="/" class="logo">
            <span class="logo-mark">S</span>
            <span class="logo-text">Snada <em>Studio</em></span>
        </a>
        <button class="mobile-nav-close" id="mobile-nav-close" aria-label="Tutup menu">✕</button>
    </div>
    <div class="mobile-nav-links">
        <a href="/" class="mobile-nav-link <?= ($current_page === 'index') ? 'active' : '' ?>">Beranda</a>
        <a href="/layanan.php" class="mobile-nav-link <?= ($current_page === 'layanan') ? 'active' : '' ?>">Layanan</a>
        <a href="/portofolio.php" class="mobile-nav-link <?= ($current_page === 'portofolio') ? 'active' : '' ?>">Portofolio</a>
        <a href="/blog.php" class="mobile-nav-link <?= ($current_page === 'blog') ? 'active' : '' ?>">Blog</a>
        <a href="/tentang.php" class="mobile-nav-link <?= ($current_page === 'tentang') ? 'active' : '' ?>">Tentang</a>
        <a href="/konsultasi.php" class="mobile-nav-link mobile-nav-cta">Konsultasi Gratis</a>
    </div>
</nav>

<main id="main-content">

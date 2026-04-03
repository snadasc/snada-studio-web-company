<?php
require_once '../includes/config.php';

// Auth check
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: /admin/login.php');
    exit;
}

$db = getDB();
$stats = ['portfolio'=>0,'blog'=>0,'konsultasi'=>0];
if ($db) {
    foreach(['portfolio','blog_posts','konsultasi_requests'] as $i=>$tbl) {
        try {
            $stmt = $db->query("SELECT COUNT(*) FROM $tbl");
            $stats[array_keys($stats)[$i]] = $stmt->fetchColumn();
        } catch(Exception $e) {}
    }
}
$page_title = 'Dashboard Admin';
$admin_page = 'dashboard';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Dashboard</h1>
    <a href="/admin/logout.php" class="btn btn-outline btn-sm">Keluar</a>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-bottom:32px">
    <?php
    $cards = [
        ['label'=>'Total Portofolio','value'=>$stats['portfolio'],'icon'=>'🗂️','color'=>'#0f1f3d','link'=>'/admin/portfolio.php'],
        ['label'=>'Total Blog Post','value'=>$stats['blog'],'icon'=>'📝','color'=>'#1a8c8c','link'=>'/admin/blog.php'],
        ['label'=>'Konsultasi Masuk','value'=>$stats['konsultasi'],'icon'=>'📬','color'=>'#c9a84c','link'=>'/admin/konsultasi.php'],
    ];
    foreach($cards as $c): ?>
    <a href="<?=$c['link']?>" class="admin-card" style="text-decoration:none;display:block;border-left:4px solid <?=$c['color']?>">
        <div style="display:flex;align-items:center;gap:16px">
            <div style="font-size:2rem"><?=$c['icon']?></div>
            <div>
                <div style="font-family:var(--font-serif);font-size:2rem;font-weight:900;color:<?=$c['color']?>"><?=$c['value']?></div>
                <div style="font-size:13px;color:var(--text-light)"><?=$c['label']?></div>
            </div>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-card">
    <h3 style="font-family:var(--font-serif);color:var(--oxford);margin-bottom:16px">Menu Cepat</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px">
        <a href="/admin/portfolio.php" class="btn btn-outline">Kelola Portofolio</a>
        <a href="/admin/portfolio_add.php" class="btn btn-outline">+ Tambah Portofolio</a>
        <a href="/admin/blog.php" class="btn btn-outline">Kelola Blog</a>
        <a href="/admin/blog_add.php" class="btn btn-outline">+ Tambah Blog Post</a>
        <a href="/admin/konsultasi.php" class="btn btn-outline">Lihat Konsultasi</a>
        <a href="/" target="_blank" class="btn btn-gold">Lihat Website →</a>
    </div>
</div>

<?php require 'includes/admin_footer.php'; ?>

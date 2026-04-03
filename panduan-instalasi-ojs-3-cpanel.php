<?php
require_once '../includes/config.php';

// Try DB first
$db = getDB();
$post = null;
$slug = 'panduan-instalasi-ojs-3-cpanel';
if ($db) {
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug=? AND published=1 LIMIT 1");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
}

// Fallback static data
if (!$post) {
    $post = [
        'id' => 1,
        'title' => 'Panduan Lengkap Instalasi OJS 3.x di cPanel',
        'category' => 'OJS Guide',
        'read_time' => '8 mnt',
        'excerpt' => 'Tutorial langkah demi langkah instalasi OJS 3.x di shared hosting cPanel, dari setup database hingga konfigurasi SMTP.',
        'content' => "**1. Persiapan Server**\n\nPastikan server Anda memenuhi persyaratan minimum:\n- PHP 7.4 atau lebih baru (direkomendasikan PHP 8.1)\n- MySQL 5.7+ atau MariaDB 10.3+\n- Apache/Nginx dengan mod_rewrite aktif\n- Minimum 2GB RAM\n\n**2. Download OJS**\n\nUnduh versi terbaru OJS dari situs resmi PKP di pkp.sfu.ca. Saat artikel ini ditulis, versi stabil terbaru adalah OJS 3.3.0-17.\n\n**3. Instalasi Database**\n\nBuat database MySQL baru:\n- Nama database: nama_jurnal_db\n- User: nama_jurnal_user\n- Password: gunakan password yang kuat\n\n**4. Konfigurasi OJS**\n\nEdit file config.inc.php dan isi pengaturan database, base_url, dan direktori file. Pastikan folder files_dir berada di luar public_html untuk keamanan.\n\n**5. Pengaturan Email SMTP**\n\nKonfigurasi SMTP penting agar notifikasi artikel berfungsi. Gunakan SMTP server institusi atau layanan seperti SendGrid/Mailgun.\n\n**6. Plugin Crossref DOI**\n\nSetelah instalasi selesai, aktifkan plugin Crossref DOI melalui menu Plugins. Daftarkan akun Crossref terlebih dahulu di crossref.org.\n\nDengan panduan ini, jurnal Anda sudah siap menerima submission pertama. Hubungi tim Snada Studio jika membutuhkan bantuan setup profesional.",
        'tags' => 'OJS 3.x,Instalasi,Crossref',
        'created_at' => '2025-03-15',
        'slug' => $slug,
        'featured' => 1,
    ];
}

// Get related posts
$related = [];
if ($db) {
    $stmt = $db->prepare("SELECT id,title,category,read_time,slug,created_at FROM blog_posts WHERE published=1 AND id!=? AND category=? LIMIT 3");
    $stmt->execute([$post['id'], $post['category']]);
    $related = $stmt->fetchAll();
}

if (empty($related)) {
    $related = [
        ['title'=>'Cara Mengaktifkan DOI Crossref di OJS 3.x','category'=>'OJS Guide','read_time'=>'7 mnt','slug'=>'cara-aktifkan-doi-crossref-ojs','created_at'=>'2025-01-22'],
        ['title'=>'Checklist Kepatuhan Sinta: 25 Kriteria','category'=>'Best Practice','read_time'=>'5 mnt','slug'=>'checklist-kepatuhan-sinta','created_at'=>'2025-02-05'],
    ];
}

$page_title = $post['title'];
$page_desc = $post['excerpt'];
require_once '../includes/header.php';

// Parse content: convert markdown-like format to HTML
function parseContent($text) {
    $lines = explode("\n", $text);
    $html = '';
    foreach ($lines as $line) {
        $line = htmlspecialchars(trim($line), ENT_QUOTES, 'UTF-8');
        if (preg_match('/^\*\*(.+)\*\*$/', $line, $m)) {
            $html .= '<h3>' . $m[1] . '</h3>';
        } elseif (preg_match('/^\*\*(.+?)\*\*(.*)$/', $line, $m)) {
            $html .= '<p><strong>' . $m[1] . '</strong>' . $m[2] . '</p>';
        } elseif (preg_match('/^- (.+)$/', $line, $m)) {
            $html .= '<li>' . $m[1] . '</li>';
        } elseif (preg_match('/^\d+\. (.+)$/', $line, $m)) {
            $html .= '<li>' . $m[1] . '</li>';
        } elseif ($line === '') {
            $html .= '<br>';
        } else {
            $html .= '<p>' . $line . '</p>';
        }
    }
    return $html;
}

$tags = is_string($post['tags']) ? explode(',', $post['tags']) : ($post['tags'] ?? []);
?>

<!-- PAGE HERO (BLOG) -->
<section class="page-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb">
            <a href="/">Beranda</a><span class="breadcrumb-sep">/</span>
            <a href="/blog.php">Blog</a><span class="breadcrumb-sep">/</span>
            <span><?=sanitize($post['category'])?></span>
        </nav>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
            <span class="badge badge-teal"><?=sanitize($post['category'])?></span>
            <span style="color:rgba(255,255,255,.5);font-size:13px"><?=sanitize($post['read_time']??'5 mnt')?> baca</span>
        </div>
        <h1 class="page-hero-title" style="max-width:760px"><?=sanitize($post['title'])?></h1>
        <div class="article-meta" style="margin-top:16px">
            <span style="color:rgba(255,255,255,.5)"><?=formatDate($post['created_at'])?></span>
            <span style="color:rgba(255,255,255,.3)">·</span>
            <span style="color:rgba(255,255,255,.5)">Tim Snada Studio</span>
        </div>
    </div>
</section>

<!-- ARTICLE -->
<div class="container">
    <div class="article-layout">
        <!-- MAIN CONTENT -->
        <article class="article-content">
            <div class="article-body">
                <?= parseContent($post['content']) ?>
            </div>

            <!-- Tags -->
            <div class="article-tags">
                <?php foreach($tags as $tag): ?>
                <a href="/blog.php?cat=<?=urlencode(trim($tag))?>" class="badge badge-oxford"><?=sanitize(trim($tag))?></a>
                <?php endforeach; ?>
            </div>

            <!-- Navigation -->
            <div style="display:flex;gap:14px;margin-top:40px;flex-wrap:wrap">
                <a href="/blog.php" class="btn btn-outline">← Kembali ke Blog</a>
                <a href="/konsultasi.php" class="btn btn-gold">Butuh Bantuan? Konsultasi Gratis</a>
            </div>
        </article>

        <!-- SIDEBAR -->
        <aside class="article-sidebar">
            <!-- CTA -->
            <div class="sidebar-card" style="background:var(--oxford);border-color:transparent;margin-bottom:20px">
                <h4 style="color:var(--white)">Butuh Bantuan Teknis?</h4>
                <p style="font-size:13px;color:rgba(255,255,255,.6);margin-bottom:14px;line-height:1.6">Tim Snada Studio siap membantu setup dan konfigurasi OJS Anda.</p>
                <a href="/konsultasi.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-bottom:8px">Konsultasi Gratis</a>
                <a href="https://wa.me/<?=WA_NUMBER?>" target="_blank" rel="noopener" class="btn btn-outline-white" style="width:100%;justify-content:center">Chat WhatsApp</a>
            </div>

            <!-- Related Posts -->
            <?php if(!empty($related)): ?>
            <div class="sidebar-card">
                <h4>Artikel Terkait</h4>
                <?php foreach($related as $r): ?>
                <a href="/blog/<?=sanitize($r['slug']??slug($r['title']))?>.php" class="related-post">
                    <h5><?=sanitize($r['title'])?></h5>
                    <span><?=sanitize($r['read_time']??'5 mnt')?> baca · <?=formatDate($r['created_at'])?></span>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Categories -->
            <div class="sidebar-card" style="margin-top:20px">
                <h4>Kategori</h4>
                <?php foreach(['OJS Guide','Indeksasi','Teknis','Best Practice','Desain'] as $cat): ?>
                <a href="/blog.php?cat=<?=urlencode($cat)?>" style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--gray-100);font-size:14px;color:var(--text-body);text-decoration:none;transition:color .2s">
                    <span><?=sanitize($cat)?></span>
                    <span style="color:var(--teal)">→</span>
                </a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

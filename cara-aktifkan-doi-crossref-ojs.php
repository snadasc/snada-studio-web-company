<?php
require_once '../includes/config.php';
$slug = 'cara-aktifkan-doi-crossref-ojs';
$db = getDB();
$post = null;
if ($db) {
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug=? AND published=1 LIMIT 1");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
}
if (!$post) {
    // Redirect to blog list if not found in DB
    header('Location: /blog.php');
    exit;
}
$related = [];
if ($db) {
    $stmt = $db->prepare("SELECT id,title,category,read_time,slug,created_at FROM blog_posts WHERE published=1 AND id!=? AND category=? LIMIT 3");
    $stmt->execute([$post['id'], $post['category']]);
    $related = $stmt->fetchAll();
}
$page_title = $post['title'];
$page_desc = $post['excerpt'];
require_once '../includes/header.php';
function parseContent($text) {
    $lines = explode("\n", $text);
    $html = '';
    foreach ($lines as $line) {
        $line = htmlspecialchars(trim($line), ENT_QUOTES, 'UTF-8');
        if (preg_match('/^\*\*(.+)\*\*$/', $line, $m)) { $html .= '<h3>'.$m[1].'</h3>'; }
        elseif (preg_match('/^\*\*(.+?)\*\*(.*)$/', $line, $m)) { $html .= '<p><strong>'.$m[1].'</strong>'.$m[2].'</p>'; }
        elseif (preg_match('/^- (.+)$/', $line, $m)) { $html .= '<li>'.$m[1].'</li>'; }
        elseif (preg_match('/^\d+\. (.+)$/', $line, $m)) { $html .= '<li>'.$m[1].'</li>'; }
        elseif ($line === '') { $html .= '<br>'; }
        else { $html .= '<p>'.$line.'</p>'; }
    }
    return $html;
}
$tags = is_string($post['tags']) ? explode(',', $post['tags']) : ($post['tags'] ?? []);
?>
<section class="page-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb"><a href="/">Beranda</a><span class="breadcrumb-sep">/</span><a href="/blog.php">Blog</a><span class="breadcrumb-sep">/</span><span><?=sanitize($post['category'])?></span></nav>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px"><span class="badge badge-teal"><?=sanitize($post['category'])?></span><span style="color:rgba(255,255,255,.5);font-size:13px"><?=sanitize($post['read_time']??'5 mnt')?> baca</span></div>
        <h1 class="page-hero-title" style="max-width:760px"><?=sanitize($post['title'])?></h1>
        <div class="article-meta" style="margin-top:16px"><span style="color:rgba(255,255,255,.5)"><?=formatDate($post['created_at'])?></span><span style="color:rgba(255,255,255,.3)">·</span><span style="color:rgba(255,255,255,.5)">Tim Snada Studio</span></div>
    </div>
</section>
<div class="container"><div class="article-layout">
    <article class="article-content">
        <div class="article-body"><?= parseContent($post['content']) ?></div>
        <div class="article-tags"><?php foreach($tags as $tag): ?><a href="/blog.php?cat=<?=urlencode(trim($tag))?>" class="badge badge-oxford"><?=sanitize(trim($tag))?></a><?php endforeach; ?></div>
        <div style="display:flex;gap:14px;margin-top:40px;flex-wrap:wrap">
            <a href="/blog.php" class="btn btn-outline">← Kembali ke Blog</a>
            <a href="/konsultasi.php" class="btn btn-gold">Butuh Bantuan? Konsultasi Gratis</a>
        </div>
    </article>
    <aside class="article-sidebar">
        <div class="sidebar-card" style="background:var(--oxford);border-color:transparent;margin-bottom:20px">
            <h4 style="color:var(--white)">Butuh Bantuan Teknis?</h4>
            <p style="font-size:13px;color:rgba(255,255,255,.6);margin-bottom:14px;line-height:1.6">Tim Snada Studio siap membantu.</p>
            <a href="/konsultasi.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-bottom:8px">Konsultasi Gratis</a>
            <a href="https://wa.me/<?=WA_NUMBER?>" target="_blank" rel="noopener" class="btn btn-outline-white" style="width:100%;justify-content:center">Chat WhatsApp</a>
        </div>
        <?php if(!empty($related)): ?>
        <div class="sidebar-card">
            <h4>Artikel Terkait</h4>
            <?php foreach($related as $r): ?>
            <a href="/blog/<?=sanitize($r['slug']??slug($r['title']))?>.php" class="related-post">
                <h5><?=sanitize($r['title'])?></h5>
                <span><?=sanitize($r['read_time']??'5 mnt')?> baca</span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </aside>
</div></div>
<?php require_once '../includes/footer.php'; ?>

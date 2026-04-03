<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = sanitize($_POST['title'] ?? '');
    $slug_val  = slug($_POST['slug'] ?? $_POST['title'] ?? '');
    $category  = sanitize($_POST['category'] ?? '');
    $read_time = sanitize($_POST['read_time'] ?? '5 mnt');
    $excerpt   = sanitize($_POST['excerpt'] ?? '');
    $content   = sanitize($_POST['content'] ?? '');
    $tags      = sanitize($_POST['tags'] ?? '');
    $featured  = intval($_POST['featured'] ?? 0);
    $published = intval($_POST['published'] ?? 0);

    if (!$title || !$category || !$excerpt || !$content) {
        $error = 'Mohon lengkapi semua field wajib.';
    } else {
        $db = getDB();
        if ($db) {
            $stmt = $db->prepare("INSERT INTO blog_posts (title,slug,category,read_time,excerpt,content,tags,featured,published,created_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())");
            $stmt->execute([$title,$slug_val,$category,$read_time,$excerpt,$content,$tags,$featured,$published]);
            header('Location: /admin/blog.php?msg=saved');
            exit;
        } else {
            $error = 'Gagal terhubung ke database.';
        }
    }
}

$page_title = 'Tambah Blog Post';
$admin_page = 'blog';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Tambah Blog Post</h1>
    <a href="/admin/blog.php" class="btn btn-outline">← Kembali</a>
</div>

<?php if($error): ?><div class="alert alert-error"><?=sanitize($error)?></div><?php endif; ?>

<form method="POST" action="" style="max-width:800px">
    <div class="admin-card" style="display:flex;flex-direction:column;gap:20px">
        <div class="form-group">
            <label class="form-label">Judul Artikel *</label>
            <input type="text" name="title" class="form-input" required value="<?=sanitize($_POST['title']??'')?>">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Slug (URL)</label>
                <input type="text" name="slug" class="form-input" placeholder="auto-generate dari judul" value="<?=sanitize($_POST['slug']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <select name="category" class="form-select" required>
                    <?php foreach(['OJS Guide','Indeksasi','Teknis','Best Practice','Desain'] as $c): ?>
                    <option value="<?=$c?>" <?=($_POST['category']??'')===$c?'selected':''?>><?=$c?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Waktu Baca</label>
            <input type="text" name="read_time" class="form-input" placeholder="contoh: 8 mnt" value="<?=sanitize($_POST['read_time']??'')?>">
        </div>
        <div class="form-group">
            <label class="form-label">Ringkasan (Excerpt) *</label>
            <textarea name="excerpt" class="form-textarea" rows="3" required><?=sanitize($_POST['excerpt']??'')?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Konten Artikel * <small style="color:var(--text-light)">(gunakan **Bold** untuk heading)</small></label>
            <textarea name="content" class="form-textarea" rows="20" style="font-family:monospace;font-size:13px" required><?=sanitize($_POST['content']??'')?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Tags (pisahkan dengan koma)</label>
            <input type="text" name="tags" class="form-input" placeholder="OJS,DOAJ,Indeksasi" value="<?=sanitize($_POST['tags']??'')?>">
        </div>
        <div style="display:flex;gap:24px">
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer">
                <input type="checkbox" name="featured" value="1" <?=!empty($_POST['featured'])?'checked':''?>> Featured
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer">
                <input type="checkbox" name="published" value="1" checked> Publikasikan
            </label>
        </div>
        <div style="display:flex;gap:12px">
            <button type="submit" class="btn btn-gold">Simpan Post</button>
            <a href="/admin/blog.php" class="btn btn-outline">Batal</a>
        </div>
    </div>
</form>

<?php require 'includes/admin_footer.php'; ?>

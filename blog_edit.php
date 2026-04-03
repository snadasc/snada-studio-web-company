<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: /admin/blog.php'); exit; }

$db = getDB();
if (!$db) { die('Database tidak tersedia.'); }

$stmt = $db->prepare("SELECT * FROM blog_posts WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) { header('Location: /admin/blog.php'); exit; }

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
        $stmt2 = $db->prepare("UPDATE blog_posts SET title=?,slug=?,category=?,read_time=?,excerpt=?,content=?,tags=?,featured=?,published=?,updated_at=NOW() WHERE id=?");
        $stmt2->execute([$title,$slug_val,$category,$read_time,$excerpt,$content,$tags,$featured,$published,$id]);
        header('Location: /admin/blog.php?msg=saved');
        exit;
    }
    $post = array_merge($post, $_POST);
}

$page_title = 'Edit Blog Post';
$admin_page = 'blog';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Edit Blog Post</h1>
    <a href="/admin/blog.php" class="btn btn-outline">← Kembali</a>
</div>
<?php if($error): ?><div class="alert alert-error"><?=sanitize($error)?></div><?php endif; ?>

<form method="POST" action="" style="max-width:800px">
    <div class="admin-card" style="display:flex;flex-direction:column;gap:20px">
        <div class="form-group">
            <label class="form-label">Judul Artikel *</label>
            <input type="text" name="title" class="form-input" required value="<?=sanitize($post['title'])?>">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-input" value="<?=sanitize($post['slug'])?>">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <select name="category" class="form-select" required>
                    <?php foreach(['OJS Guide','Indeksasi','Teknis','Best Practice','Desain'] as $c): ?>
                    <option value="<?=$c?>" <?=$post['category']===$c?'selected':''?>><?=$c?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Waktu Baca</label>
            <input type="text" name="read_time" class="form-input" value="<?=sanitize($post['read_time']??'')?>">
        </div>
        <div class="form-group">
            <label class="form-label">Ringkasan *</label>
            <textarea name="excerpt" class="form-textarea" rows="3" required><?=sanitize($post['excerpt'])?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Konten Artikel *</label>
            <textarea name="content" class="form-textarea" rows="20" style="font-family:monospace;font-size:13px" required><?=sanitize($post['content'])?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Tags</label>
            <input type="text" name="tags" class="form-input" value="<?=sanitize($post['tags']??'')?>">
        </div>
        <div style="display:flex;gap:24px">
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer">
                <input type="checkbox" name="featured" value="1" <?=$post['featured']?'checked':''?>> Featured
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer">
                <input type="checkbox" name="published" value="1" <?=$post['published']?'checked':''?>> Publikasikan
            </label>
        </div>
        <div style="display:flex;gap:12px">
            <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
            <a href="/admin/blog.php" class="btn btn-outline">Batal</a>
        </div>
    </div>
</form>

<?php require 'includes/admin_footer.php'; ?>

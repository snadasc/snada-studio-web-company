<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: /admin/portfolio.php'); exit; }

$db = getDB();
if (!$db) { die('Database tidak tersedia.'); }

$stmt = $db->prepare("SELECT * FROM portfolio WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { header('Location: /admin/portfolio.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = sanitize($_POST['title'] ?? '');
    $slug_val    = slug($_POST['slug'] ?? $_POST['title'] ?? '');
    $category    = sanitize($_POST['category'] ?? '');
    $excerpt     = sanitize($_POST['excerpt'] ?? '');
    $emoji       = sanitize($_POST['emoji'] ?? '📰');
    $color_from  = sanitize($_POST['color_from'] ?? '#0f1f3d');
    $color_to    = sanitize($_POST['color_to'] ?? '#1a8c8c');
    $client      = sanitize($_POST['client'] ?? '');
    $duration    = sanitize($_POST['duration'] ?? '');
    $tahun       = sanitize($_POST['tahun'] ?? date('Y'));
    $url         = sanitize($_POST['url'] ?? '');
    $m1v         = sanitize($_POST['metric1_value'] ?? '');
    $m1l         = sanitize($_POST['metric1_label'] ?? '');
    $m2v         = sanitize($_POST['metric2_value'] ?? '');
    $m2l         = sanitize($_POST['metric2_label'] ?? '');
    $tags        = sanitize($_POST['tags'] ?? '');
    $challenge   = sanitize($_POST['challenge'] ?? '');
    $solution    = sanitize($_POST['solution'] ?? '');
    $result      = sanitize($_POST['result'] ?? '');
    $featured    = intval($_POST['featured'] ?? 0);
    $published   = intval($_POST['published'] ?? 1);
    $sort_order  = intval($_POST['sort_order'] ?? 0);

    if (!$title || !$category || !$excerpt) {
        $error = 'Mohon lengkapi semua field wajib.';
    } else {
        $stmt2 = $db->prepare("UPDATE portfolio SET title=?,slug=?,category=?,excerpt=?,emoji=?,color_from=?,color_to=?,client=?,duration=?,tahun=?,url=?,metric1_value=?,metric1_label=?,metric2_value=?,metric2_label=?,tags=?,challenge=?,solution=?,result_text=?,featured=?,published=?,sort_order=?,updated_at=NOW() WHERE id=?");
        $stmt2->execute([$title,$slug_val,$category,$excerpt,$emoji,$color_from,$color_to,$client,$duration,$tahun,$url,$m1v,$m1l,$m2v,$m2l,$tags,$challenge,$solution,$result,$featured,$published,$sort_order,$id]);
        header('Location: /admin/portfolio.php?msg=saved');
        exit;
    }
    $item = array_merge($item, $_POST);
}

$page_title = 'Edit Portofolio';
$admin_page = 'portfolio';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Edit Portofolio</h1>
    <a href="/admin/portfolio.php" class="btn btn-outline">← Kembali</a>
</div>
<?php if($error): ?><div class="alert alert-error"><?=sanitize($error)?></div><?php endif; ?>

<form method="POST" action="" style="max-width:800px">
    <div class="admin-card" style="display:flex;flex-direction:column;gap:20px">
        <div class="form-group">
            <label class="form-label">Judul *</label>
            <input type="text" name="title" class="form-input" required value="<?=sanitize($item['title'])?>">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-input" value="<?=sanitize($item['slug'])?>">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <select name="category" class="form-select" required>
                    <?php foreach(['OJS Setup','Indeksasi','Migrasi','Desain','Setup Lengkap'] as $c): ?>
                    <option value="<?=$c?>" <?=$item['category']===$c?'selected':''?>><?=$c?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Ringkasan *</label>
            <textarea name="excerpt" class="form-textarea" rows="3" required><?=sanitize($item['excerpt'])?></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Emoji</label>
                <input type="text" name="emoji" class="form-input" value="<?=sanitize($item['emoji']??'📰')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Warna Dari</label>
                <input type="color" name="color_from" class="form-input" value="<?=sanitize($item['color_from']??'#0f1f3d')?>" style="padding:6px">
            </div>
            <div class="form-group">
                <label class="form-label">Warna Ke</label>
                <input type="color" name="color_to" class="form-input" value="<?=sanitize($item['color_to']??'#1a8c8c')?>" style="padding:6px">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Metric 1 Nilai</label>
                <input type="text" name="metric1_value" class="form-input" value="<?=sanitize($item['metric1_value']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Metric 1 Label</label>
                <input type="text" name="metric1_label" class="form-input" value="<?=sanitize($item['metric1_label']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Metric 2 Nilai</label>
                <input type="text" name="metric2_value" class="form-input" value="<?=sanitize($item['metric2_value']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Metric 2 Label</label>
                <input type="text" name="metric2_label" class="form-input" value="<?=sanitize($item['metric2_label']??'')?>">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Klien</label>
                <input type="text" name="client" class="form-input" value="<?=sanitize($item['client']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Durasi</label>
                <input type="text" name="duration" class="form-input" value="<?=sanitize($item['duration']??'')?>">
            </div>
            <div class="form-group">
                <label class="form-label">Tahun</label>
                <input type="text" name="tahun" class="form-input" value="<?=sanitize($item['tahun']??date('Y'))?>">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">URL Website Klien</label>
            <input type="url" name="url" class="form-input" value="<?=sanitize($item['url']??'')?>">
        </div>
        <div class="form-group">
            <label class="form-label">Tags</label>
            <input type="text" name="tags" class="form-input" value="<?=sanitize($item['tags']??'')?>">
        </div>
        <div class="form-group">
            <label class="form-label">Tantangan/Latar Belakang</label>
            <textarea name="challenge" class="form-textarea" rows="4"><?=sanitize($item['challenge']??'')?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Solusi (satu per baris)</label>
            <textarea name="solution" class="form-textarea" rows="6"><?=sanitize($item['solution']??'')?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Hasil yang Dicapai</label>
            <textarea name="result" class="form-textarea" rows="4"><?=sanitize($item['result_text']??'')?></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" class="form-input" value="<?=$item['sort_order']??0?>">
            </div>
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;padding-top:24px">
                <input type="checkbox" name="featured" value="1" <?=$item['featured']?'checked':''?>> Featured
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;padding-top:24px">
                <input type="checkbox" name="published" value="1" <?=$item['published']?'checked':''?>> Publikasikan
            </label>
        </div>
        <div style="display:flex;gap:12px">
            <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
            <a href="/admin/portfolio.php" class="btn btn-outline">Batal</a>
        </div>
    </div>
</form>

<?php require 'includes/admin_footer.php'; ?>

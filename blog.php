<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    $db = getDB();
    if ($db && $id > 0) {
        $stmt = $db->prepare("DELETE FROM blog_posts WHERE id=?");
        $stmt->execute([$id]);
        header('Location: /admin/blog.php?msg=deleted');
        exit;
    }
}

$db = getDB();
$posts = [];
if ($db) {
    $stmt = $db->query("SELECT * FROM blog_posts ORDER BY featured DESC, created_at DESC");
    $posts = $stmt->fetchAll();
}

$page_title = 'Kelola Blog';
$admin_page = 'blog';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Blog Posts</h1>
    <a href="/admin/blog_add.php" class="btn btn-gold">+ Tambah Post</a>
</div>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success" data-autohide>
    <?= $_GET['msg']==='deleted' ? 'Post berhasil dihapus.' : 'Post berhasil disimpan.' ?>
</div>
<?php endif; ?>

<div style="background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:auto">
    <?php if(empty($posts)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">📝</div>
        <h3>Belum ada blog post</h3>
        <p>Tulis artikel pertama Anda.</p>
    </div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th>Judul</th><th>Kategori</th><th>Waktu Baca</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach($posts as $post): ?>
            <tr>
                <td>
                    <strong><?=sanitize($post['title'])?></strong>
                    <?php if($post['featured']): ?><span class="badge badge-gold" style="margin-left:8px">Featured</span><?php endif; ?>
                </td>
                <td><?=sanitize($post['category'])?></td>
                <td><?=sanitize($post['read_time']??'—')?></td>
                <td><?=$post['published']?'<span class="badge badge-teal">Aktif</span>':'<span class="badge badge-oxford">Draft</span>'?></td>
                <td><?=date('d/m/Y',strtotime($post['created_at']))?></td>
                <td style="white-space:nowrap">
                    <a href="/blog/<?=sanitize($post['slug'])?>.php" target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                    <a href="/admin/blog_edit.php?id=<?=$post['id']?>" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus post ini?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?=$post['id']?>">
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require 'includes/admin_footer.php'; ?>

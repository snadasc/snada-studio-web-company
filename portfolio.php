<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    $db = getDB();
    if ($db && $id > 0) {
        $stmt = $db->prepare("DELETE FROM portfolio WHERE id=?");
        $stmt->execute([$id]);
        header('Location: /admin/portfolio.php?msg=deleted');
        exit;
    }
}

$db = getDB();
$items = [];
if ($db) {
    $stmt = $db->query("SELECT * FROM portfolio ORDER BY sort_order ASC, created_at DESC");
    $items = $stmt->fetchAll();
}

$page_title = 'Kelola Portofolio';
$admin_page = 'portfolio';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Portofolio</h1>
    <a href="/admin/portfolio_add.php" class="btn btn-gold">+ Tambah Baru</a>
</div>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success" data-autohide>
    <?= $_GET['msg']==='deleted' ? 'Item berhasil dihapus.' : 'Item berhasil disimpan.' ?>
</div>
<?php endif; ?>

<div style="background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:auto">
    <?php if(empty($items)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">🗂️</div>
        <h3>Belum ada portofolio</h3>
        <p>Tambah item portofolio pertama Anda.</p>
    </div>
    <?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Urutan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td>
                    <strong><?=sanitize($item['title'])?></strong>
                    <?php if($item['featured']): ?><span class="badge badge-gold" style="margin-left:8px">Featured</span><?php endif; ?>
                </td>
                <td><?=sanitize($item['category'])?></td>
                <td><?=$item['sort_order']?></td>
                <td><?=$item['published']?'<span class="badge badge-teal">Aktif</span>':'<span class="badge badge-oxford">Draft</span>'?></td>
                <td style="white-space:nowrap">
                    <a href="/admin/portfolio_edit.php?id=<?=$item['id']?>" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus item ini?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?=$item['id']?>">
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

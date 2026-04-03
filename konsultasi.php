<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

$db = getDB();
$items = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM konsultasi_requests ORDER BY created_at DESC");
        $items = $stmt->fetchAll();
    } catch(Exception $e) {}
}

$page_title = 'Permintaan Konsultasi';
$admin_page = 'konsultasi';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Permintaan Konsultasi</h1>
    <span style="font-size:13px;color:var(--text-light)"><?=count($items)?> total permintaan</span>
</div>

<div style="background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:auto">
    <?php if(empty($items)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">📬</div>
        <h3>Belum ada permintaan konsultasi</h3>
        <p>Permintaan dari form konsultasi akan muncul di sini.</p>
    </div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th>Nama</th><th>Institusi</th><th>Layanan</th><th>Kontak</th><th>Pesan</th><th>Tanggal</th></tr></thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td>
                    <strong><?=sanitize($item['nama'])?></strong><br>
                    <a href="mailto:<?=sanitize($item['email'])?>" style="font-size:12px;color:var(--teal)"><?=sanitize($item['email'])?></a>
                </td>
                <td><?=sanitize($item['institusi'])?></td>
                <td><span class="badge badge-oxford" style="font-size:11px"><?=sanitize($item['layanan'])?></span></td>
                <td>
                    <?php if(!empty($item['kontak'])): ?>
                    <a href="https://wa.me/<?=preg_replace('/\D/','',$item['kontak'])?>" target="_blank" rel="noopener" class="btn btn-gold btn-sm">WA</a>
                    <?php endif; ?>
                </td>
                <td style="max-width:240px">
                    <span style="font-size:13px;color:var(--text-light);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
                        <?=sanitize($item['pesan']??'—')?>
                    </span>
                </td>
                <td style="white-space:nowrap;font-size:13px;color:var(--text-light)">
                    <?=date('d/m/Y H:i',strtotime($item['created_at']))?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require 'includes/admin_footer.php'; ?>

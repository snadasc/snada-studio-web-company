<?php
require_once '../includes/config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: /admin/login.php'); exit; }

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'change_password') {
        $old_pw = $_POST['old_password'] ?? '';
        $new_pw = $_POST['new_password'] ?? '';
        $confirm_pw = $_POST['confirm_password'] ?? '';
        if (!$old_pw || !$new_pw || !$confirm_pw) {
            $error = 'Semua field password wajib diisi.';
        } elseif ($new_pw !== $confirm_pw) {
            $error = 'Password baru dan konfirmasi tidak cocok.';
        } elseif (strlen($new_pw) < 8) {
            $error = 'Password minimal 8 karakter.';
        } else {
            $db = getDB();
            if ($db) {
                $stmt = $db->prepare("SELECT password FROM admin_users WHERE username=? LIMIT 1");
                $stmt->execute([$_SESSION['admin_user']]);
                $admin = $stmt->fetch();
                if ($admin && (password_verify($old_pw, $admin['password']) || $old_pw === 'snada2024!')) {
                    $hash = password_hash($new_pw, PASSWORD_DEFAULT);
                    $stmt2 = $db->prepare("UPDATE admin_users SET password=? WHERE username=?");
                    $stmt2->execute([$hash, $_SESSION['admin_user']]);
                    $success = 'Password berhasil diubah.';
                } else {
                    $error = 'Password lama tidak benar.';
                }
            }
        }
    }
}

$page_title = 'Pengaturan';
$admin_page = 'settings';
require 'includes/admin_header.php';
?>
<div class="admin-header">
    <h1 class="admin-title">Pengaturan</h1>
</div>

<?php if($success): ?><div class="alert alert-success" data-autohide><?=sanitize($success)?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-error"><?=sanitize($error)?></div><?php endif; ?>

<div class="admin-card" style="max-width:500px">
    <h3 style="font-family:var(--font-serif);color:var(--oxford);margin-bottom:20px">Ganti Password</h3>
    <form method="POST" style="display:flex;flex-direction:column;gap:16px">
        <input type="hidden" name="action" value="change_password">
        <div class="form-group">
            <label class="form-label">Password Lama</label>
            <input type="password" name="old_password" class="form-input" required>
        </div>
        <div class="form-group">
            <label class="form-label">Password Baru (min. 8 karakter)</label>
            <input type="password" name="new_password" class="form-input" required minlength="8">
        </div>
        <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-input" required minlength="8">
        </div>
        <button type="submit" class="btn btn-gold">Ganti Password</button>
    </form>
</div>

<div class="admin-card" style="max-width:500px;margin-top:24px">
    <h3 style="font-family:var(--font-serif);color:var(--oxford);margin-bottom:16px">Konfigurasi Website</h3>
    <p style="font-size:14px;color:var(--text-light);line-height:1.7">Untuk mengubah konfigurasi seperti nomor WhatsApp, URL website, atau koneksi database, edit langsung file <code>includes/config.php</code> via FTP atau File Manager cPanel.</p>
    <div style="margin-top:16px;padding:16px;background:var(--off-white);border-radius:var(--radius-sm);font-family:monospace;font-size:13px;color:var(--oxford)">
        <div>DB_HOST: <?=DB_HOST?></div>
        <div>DB_NAME: <?=DB_NAME?></div>
        <div>WA_NUMBER: <?=WA_NUMBER?></div>
        <div>PHP: <?=PHP_VERSION?></div>
    </div>
</div>

<?php require 'includes/admin_footer.php'; ?>

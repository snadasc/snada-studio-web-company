<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'snadastudio_db');
define('DB_USER', 'snadastudio_user');
define('DB_PASS', 'your_password_here');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'Snada Studio');
define('SITE_URL', 'https://yourdomain.com');
define('WA_NUMBER', '6281234567890');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log("DB Connection failed: " . $e->getMessage());
            return null;
        }
    }
    return $pdo;
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatDate($dateStr) {
    if (!$dateStr) return '';
    $months = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $date = new DateTime($dateStr);
    $d = $date->format('j');
    $m = $date->format('m');
    $y = $date->format('Y');
    return $d . ' ' . $months[$m] . ' ' . $y;
}

function slug($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

session_start();
?>

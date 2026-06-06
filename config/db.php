<?php
/**
 * Koneksi database untuk "BunakenDive".
 * Default mengikuti setup XAMPP standar: host localhost, user root, tanpa password.
 * Saat deploy ke hosting, ubah nilai di bawah sesuai kredensial dari panel hosting.
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'bunaken_wisata');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

$pdo_options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $pdo_options);
} catch (PDOException $e) {
    http_response_code(500);
    die(
        '<div style="font-family:Segoe UI,Arial,sans-serif;max-width:640px;margin:60px auto;'
        . 'padding:24px;border:2px solid #0a6e8c;background:#e8f6fb;color:#0b3a4a;border-radius:8px">'
        . '<h2>Gagal terhubung ke database</h2>'
        . '<p>Pastikan layanan <strong>MySQL di XAMPP sudah berjalan</strong> dan '
        . 'database <strong>bunaken_wisata</strong> sudah diimpor dari '
        . '<code>sql/bunaken_wisata.sql</code>.</p>'
        . '<p style="color:#9a2a2a">Detail: ' . htmlspecialchars($e->getMessage()) . '</p>'
        . '</div>'
    );
}

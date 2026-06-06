<?php
/**
 * Koneksi database untuk "BunakenDive".
 * Gunakan Railway environment variables untuk deployment.
 */

function env($key, $default = '')
{
    $value = getenv($key);
    return $value !== false ? $value : $default;
}

$host = env('MYSQLHOST', env('DB_HOST', '127.0.0.1'));
$port = env('MYSQLPORT', env('DB_PORT', '3306'));
$dbname = env('MYSQLDATABASE', env('MYSQL_DATABASE', env('DB_NAME', 'bunaken_wisata')));
$user = env('MYSQLUSER', env('DB_USER', 'root'));
$pass = env('MYSQLPASSWORD', env('DB_PASS', ''));
$charset = env('DB_CHARSET', 'utf8mb4');

$mysqlUrl = env('MYSQL_URL', env('MYSQL_PUBLIC_URL', ''));
if ($mysqlUrl) {
    $parts = parse_url($mysqlUrl);
    if ($parts !== false) {
        $host = $parts['host'] ?? $host;
        $port = $parts['port'] ?? $port;
        $user = $parts['user'] ?? $user;
        $pass = $parts['pass'] ?? $pass;
        $dbname = ltrim($parts['path'] ?? $dbname, '/');
    }
}

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $dbname, $charset);

$pdo_options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $pdo_options);
} catch (PDOException $e) {
    http_response_code(500);
    die(
        '<div style="font-family:Segoe UI,Arial,sans-serif;max-width:640px;margin:60px auto;'
        . 'padding:24px;border:2px solid #0a6e8c;background:#e8f6fb;color:#0b3a4a;border-radius:8px">'
        . '<h2>Gagal terhubung ke database</h2>'
        . '<p>Pastikan variabel environment Railway sudah terpasang dengan benar atau koneksi database lokal sudah aktif.</p>'
        . '<p style="color:#9a2a2a">Detail: ' . htmlspecialchars($e->getMessage()) . '</p>'
        . '</div>'
    );
}

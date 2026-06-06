<?php
/**
 * Pembantu autentikasi & otorisasi berbasis session.
 * Sertakan setelah config/db.php dan includes/functions.php.
 */

require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

/**
 * @return array{id:int,nama:string,email:string,role:string}|null
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

/**
 * Catat user ke dalam session setelah login berhasil.
 *
 * @param array<string,mixed> $user Baris dari tabel users.
 */
function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int) $user['id'],
        'nama'  => $user['nama'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];
    session_destroy();
}

/**
 * Wajib login; arahkan ke halaman login bila belum.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

/**
 * Wajib admin; tolak akses bila bukan admin.
 */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        set_flash('error', 'Halaman ini khusus untuk admin.');
        header('Location: ' . base_url('index.php'));
        exit;
    }
}

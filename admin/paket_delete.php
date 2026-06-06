<?php
/**
 * Admin — proses hapus paket (beserta file gambar bila ada).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('admin/paket.php'));
    exit;
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT gambar FROM paket WHERE id = ?');
$stmt->execute([$id]);
$gambar = $stmt->fetchColumn();

if ($gambar !== false) {
    $del = $pdo->prepare('DELETE FROM paket WHERE id = ?');
    $del->execute([$id]);
    hapus_gambar((string) $gambar, 'paket');
    set_flash('sukses', 'Paket berhasil dihapus.');
} else {
    set_flash('error', 'Paket tidak ditemukan.');
}

header('Location: ' . base_url('admin/paket.php'));
exit;

<?php
/**
 * Admin — proses hapus foto galeri (beserta file bila ada).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('admin/galeri.php'));
    exit;
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT nama_file FROM galeri WHERE id = ?');
$stmt->execute([$id]);
$file = $stmt->fetchColumn();

if ($file !== false) {
    $del = $pdo->prepare('DELETE FROM galeri WHERE id = ?');
    $del->execute([$id]);
    hapus_gambar((string) $file, 'galeri');
    set_flash('sukses', 'Foto berhasil dihapus.');
} else {
    set_flash('error', 'Foto tidak ditemukan.');
}

header('Location: ' . base_url('admin/galeri.php'));
exit;

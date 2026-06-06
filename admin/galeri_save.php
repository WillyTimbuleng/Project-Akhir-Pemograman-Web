<?php
/**
 * Admin — proses simpan foto galeri (Tambah / Edit) + upload gambar opsional.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('admin/galeri.php'));
    exit;
}

verify_csrf();

$id        = (int) ($_POST['id'] ?? 0);
$judul     = trim((string) ($_POST['judul'] ?? ''));
$deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
$kategori  = (string) ($_POST['kategori'] ?? 'lainnya');

$warna = ltrim((string) ($_POST['warna'] ?? '#0a6e8c'), '#');
$warna = preg_replace('/[^0-9a-fA-F]/', '', $warna);
if (strlen($warna) !== 6) {
    $warna = '0a6e8c';
}

$kategori_valid = ['underwater', 'pulau', 'aktivitas', 'lainnya'];
if (!in_array($kategori, $kategori_valid, true)) {
    $kategori = 'lainnya';
}

$errors = [];
if ($judul === '') { $errors[] = 'Judul foto wajib diisi.'; }

$file_baru = '';
if (!$errors) {
    try {
        $file_baru = simpan_upload($_FILES['nama_file'] ?? null, 'galeri');
    } catch (RuntimeException $e) {
        $errors[] = $e->getMessage();
    }
}

if ($errors) {
    set_flash('error', implode(' ', $errors));
    $_SESSION['old_input'] = compact('judul', 'deskripsi', 'kategori', 'warna');
    $tujuan = $id > 0 ? 'admin/galeri_form.php?id=' . $id : 'admin/galeri_form.php';
    header('Location: ' . base_url($tujuan));
    exit;
}

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT nama_file FROM galeri WHERE id = ?');
    $stmt->execute([$id]);
    $lama = (string) ($stmt->fetchColumn() ?: '');

    if ($file_baru !== '') {
        hapus_gambar($lama, 'galeri');
        $nama_file = $file_baru;
    } else {
        $nama_file = $lama;
    }

    $stmt = $pdo->prepare('UPDATE galeri SET judul = ?, deskripsi = ?, kategori = ?, nama_file = ?, warna = ? WHERE id = ?');
    $stmt->execute([$judul, $deskripsi, $kategori, $nama_file, $warna, $id]);
    set_flash('sukses', 'Foto "' . $judul . '" berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('INSERT INTO galeri (judul, deskripsi, kategori, nama_file, warna) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$judul, $deskripsi, $kategori, $file_baru, $warna]);
    set_flash('sukses', 'Foto "' . $judul . '" berhasil ditambahkan.');
}

header('Location: ' . base_url('admin/galeri.php'));
exit;

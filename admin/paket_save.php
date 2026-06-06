<?php
/**
 * Admin — proses simpan paket (Tambah / Edit) + upload gambar opsional.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('admin/paket.php'));
    exit;
}

verify_csrf();

$id         = (int) ($_POST['id'] ?? 0);
$nama_paket = trim((string) ($_POST['nama_paket'] ?? ''));
$tipe       = (string) ($_POST['tipe'] ?? 'trip_3_pulau');
$durasi     = trim((string) ($_POST['durasi'] ?? '')) ?: '1 Hari';
$harga      = max(0, (int) ($_POST['harga'] ?? 0));
$kapasitas  = max(1, (int) ($_POST['kapasitas'] ?? 1));
$deskripsi  = trim((string) ($_POST['deskripsi'] ?? ''));
$fasilitas  = trim((string) ($_POST['fasilitas'] ?? ''));
$tersedia   = isset($_POST['tersedia']) ? 1 : 0;

$warna = ltrim((string) ($_POST['warna'] ?? '#0a6e8c'), '#');
$warna = preg_replace('/[^0-9a-fA-F]/', '', $warna);
if (strlen($warna) !== 6) {
    $warna = '0a6e8c';
}

$tipe_valid = ['trip_3_pulau', 'diving', 'snorkeling', 'paket_kombo'];
if (!in_array($tipe, $tipe_valid, true)) {
    $tipe = 'trip_3_pulau';
}

// Validasi.
$errors = [];
if ($nama_paket === '') { $errors[] = 'Nama paket wajib diisi.'; }
if ($deskripsi === '')  { $errors[] = 'Deskripsi wajib diisi.'; }

// Upload gambar (opsional).
$gambar_baru = '';
if (!$errors) {
    try {
        $gambar_baru = simpan_upload($_FILES['gambar'] ?? null, 'paket');
    } catch (RuntimeException $e) {
        $errors[] = $e->getMessage();
    }
}

if ($errors) {
    set_flash('error', implode(' ', $errors));
    $_SESSION['old_input'] = compact('nama_paket', 'tipe', 'durasi', 'harga', 'kapasitas', 'deskripsi', 'fasilitas', 'warna', 'tersedia');
    $tujuan = $id > 0 ? 'admin/paket_form.php?id=' . $id : 'admin/paket_form.php';
    header('Location: ' . base_url($tujuan));
    exit;
}

if ($id > 0) {
    // Ambil gambar lama untuk diganti/dihapus bila ada upload baru.
    $stmt = $pdo->prepare('SELECT gambar FROM paket WHERE id = ?');
    $stmt->execute([$id]);
    $lama = (string) ($stmt->fetchColumn() ?: '');

    if ($gambar_baru !== '') {
        hapus_gambar($lama, 'paket');
        $gambar = $gambar_baru;
    } else {
        $gambar = $lama;
    }

    $stmt = $pdo->prepare('
        UPDATE paket
        SET nama_paket = ?, tipe = ?, durasi = ?, harga = ?, kapasitas = ?,
            deskripsi = ?, fasilitas = ?, gambar = ?, warna = ?, tersedia = ?
        WHERE id = ?
    ');
    $stmt->execute([$nama_paket, $tipe, $durasi, $harga, $kapasitas, $deskripsi, $fasilitas, $gambar, $warna, $tersedia, $id]);
    set_flash('sukses', 'Paket "' . $nama_paket . '" berhasil diperbarui.');
} else {
    $stmt = $pdo->prepare('
        INSERT INTO paket (nama_paket, tipe, durasi, harga, kapasitas, deskripsi, fasilitas, gambar, warna, tersedia)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([$nama_paket, $tipe, $durasi, $harga, $kapasitas, $deskripsi, $fasilitas, $gambar_baru, $warna, $tersedia]);
    set_flash('sukses', 'Paket "' . $nama_paket . '" berhasil ditambahkan.');
}

header('Location: ' . base_url('admin/paket.php'));
exit;

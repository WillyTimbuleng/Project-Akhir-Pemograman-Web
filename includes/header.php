<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

$page_title = $page_title ?? 'BunakenDive';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> &mdash; BunakenDive</title>
    <meta name="description" content="BunakenDive — Sistem Informasi Wisata Bahari Bunaken, Manado. Galeri, paket trip, dan pemesanan online.">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
    <link rel="icon" href="<?= e(base_url('gambar.php?judul=B&warna=0a6e8c&w=64&h=64')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(base_url('index.php')) ?>">
            <span class="brand-text">
                <span class="brand-title">BunakenDive</span>
                <span class="brand-sub">Wisata Bahari Bunaken</span>
            </span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false">Menu</button>
        <nav class="main-nav">
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <a href="<?= e(base_url('paket.php')) ?>">Paket</a>
            <a href="<?= e(base_url('galeri.php')) ?>">Galeri</a>
            <a href="<?= e(base_url('tentang.php')) ?>">Tentang</a>
            <a href="<?= e(base_url('kontak.php')) ?>">Kontak</a>
            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?>
                    <a href="<?= e(base_url('admin/dashboard.php')) ?>">Panel Admin</a>
                <?php else: ?>
                    <a href="<?= e(base_url('member/pemesanan.php')) ?>">Pesanan Saya</a>
                <?php endif; ?>
                <span class="nav-user">Halo, <?= e($user['nama']) ?></span>
                <a class="btn-nav" href="<?= e(base_url('logout.php')) ?>">Keluar</a>
            <?php else: ?>
                <a href="<?= e(base_url('login.php')) ?>">Masuk</a>
                <a class="btn-nav" href="<?= e(base_url('register.php')) ?>">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php foreach (get_flash() as $flash): ?>
    <div class="flash flash-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
<?php endforeach; ?>

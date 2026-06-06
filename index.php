<?php
/**
 * Beranda — hero, paket unggulan, dan galeri mini. [DINAMIS dari MySQL]
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

// Paket unggulan (yang tersedia), 3 termurah agar menarik untuk dipesan.
$paket = $pdo->query('
    SELECT * FROM paket WHERE tersedia = 1 ORDER BY harga ASC LIMIT 3
')->fetchAll();

// Galeri mini, 4 foto terbaru.
$galeri = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC LIMIT 4')->fetchAll();

// Statistik ringkas untuk hero.
$total_paket  = (int) $pdo->query('SELECT COUNT(*) FROM paket')->fetchColumn();
$total_galeri = (int) $pdo->query('SELECT COUNT(*) FROM galeri')->fetchColumn();

$page_title = 'Beranda';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero hero-laut">
    <h1>Selamat Datang di Bunaken</h1>
    <p>Jelajahi surga bawah laut terbaik Indonesia di Taman Nasional Bunaken, Manado.
       Pesan paket trip &amp; diving impianmu secara online bersama BunakenDive.</p>
    <div class="hero-actions">
        <a class="btn" href="<?= e(base_url('paket.php')) ?>">Lihat Paket Wisata</a>
        <a class="btn btn-secondary" href="<?= e(base_url('galeri.php')) ?>">Jelajahi Galeri</a>
    </div>
    <div class="hero-stats">
        <span><strong><?= $total_paket ?></strong> Paket Wisata</span>
        <span><strong><?= $total_galeri ?></strong> Foto Galeri</span>
        <span><strong>3</strong> Pulau Eksotis</span>
    </div>
</section>

<h2 class="section-title">Paket Unggulan</h2>
<div class="card-grid">
    <?php foreach ($paket as $p): ?>
        <article class="card">
            <a href="<?= e(base_url('paket_detail.php?id=' . $p['id'])) ?>">
                <img class="card-img" src="<?= e(img_url($p, 'paket')) ?>" alt="<?= e($p['nama_paket']) ?>">
            </a>
            <div class="card-body">
                <span class="tag"><?= e(label_tipe($p['tipe'])) ?></span>
                <h3><a href="<?= e(base_url('paket_detail.php?id=' . $p['id'])) ?>"><?= e($p['nama_paket']) ?></a></h3>
                <p class="card-meta"><?= e($p['durasi']) ?> &middot; maks <?= (int) $p['kapasitas'] ?> orang</p>
                <div class="card-foot">
                    <span class="harga"><?= rupiah($p['harga']) ?><small>/orang</small></span>
                    <a class="btn btn-sm" href="<?= e(base_url('booking.php?paket=' . $p['id'])) ?>">Pesan</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<p class="text-center"><a class="link-tampilkan" href="<?= e(base_url('paket.php')) ?>">Lihat semua paket &rarr;</a></p>

<h2 class="section-title">Sekilas Galeri</h2>
<div class="galeri-grid galeri-mini">
    <?php foreach ($galeri as $g): ?>
        <a class="galeri-item" href="<?= e(base_url('galeri.php')) ?>">
            <img src="<?= e(img_url($g, 'galeri')) ?>" alt="<?= e($g['judul']) ?>">
            <span class="galeri-cap"><?= e($g['judul']) ?></span>
        </a>
    <?php endforeach; ?>
</div>
<p class="text-center"><a class="link-tampilkan" href="<?= e(base_url('galeri.php')) ?>">Lihat galeri lengkap &rarr;</a></p>

<section class="panel info-strip">
    <h2 class="section-title" style="margin-top:0; color: #000;">Mengapa BunakenDive?</h2>
    <div class="feature-grid">
        <div class="feature"><span class="feature-ikon"></span><h3>Pemandu Lokal</h3><p>Dipandu warga lokal berpengalaman yang mengenal tiap sudut taman laut.</p></div>
        <div class="feature"><span class="feature-ikon"></span><h3>Pesan Aman</h3><p>Pemesanan online mudah dengan konfirmasi cepat dari tim kami.</p></div>
        <div class="feature"><span class="feature-ikon"></span><h3>Alat Standar</h3><p>Peralatan selam &amp; snorkeling terawat sesuai standar keselamatan.</p></div>
        <div class="feature"><span class="feature-ikon"></span><h3>Dokumentasi</h3><p>Abadikan momen bawah laut dengan documentation dari pemandu.</p></div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
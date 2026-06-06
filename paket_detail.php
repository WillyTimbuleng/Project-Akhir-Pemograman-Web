<?php
/**
 * Detail satu paket wisata + tombol pesan. [DINAMIS dari MySQL]
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM paket WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
    set_flash('error', 'Paket wisata tidak ditemukan.');
    header('Location: ' . base_url('paket.php'));
    exit;
}

$fasilitas = array_filter(array_map('trim', explode(',', (string) $p['fasilitas'])));

$page_title = $p['nama_paket'];
require_once __DIR__ . '/includes/header.php';
?>

<p class="mt-2"><a href="<?= e(base_url('paket.php')) ?>">&larr; Kembali ke Daftar Paket</a></p>

<div class="detail-grid">
    <div class="detail-media">
        <img src="<?= e(img_url($p, 'paket')) ?>" alt="<?= e($p['nama_paket']) ?>">
    </div>
    <div class="detail-info">
        <span class="tag"><?= e(label_tipe($p['tipe'])) ?></span>
        <h1><?= e($p['nama_paket']) ?></h1>
        <p class="harga-besar"><?= rupiah($p['harga']) ?> <small>/ orang</small></p>

        <ul class="meta-list">
            <li><strong>Durasi</strong> <?= e($p['durasi']) ?></li>
            <li><strong>Kapasitas</strong> Maksimal <?= (int) $p['kapasitas'] ?> orang</li>
            <li><strong>Status</strong>
                <?php if ($p['tersedia']): ?>
                    <span class="badge badge-selesai">Tersedia</span>
                <?php else: ?>
                    <span class="badge badge-batal">Tidak Tersedia</span>
                <?php endif; ?>
            </li>
        </ul>

        <?php if ($p['tersedia']): ?>
            <a class="btn btn-block" href="<?= e(base_url('booking.php?paket=' . $p['id'])) ?>">Pesan Paket Ini</a>
        <?php else: ?>
            <button class="btn btn-block" disabled>Sementara Tidak Tersedia</button>
        <?php endif; ?>
    </div>
</div>

<div class="panel">
    <h2 class="section-title" style="margin-top:0">Deskripsi</h2>
    <p class="prose"><?= nl2br(e($p['deskripsi'])) ?></p>

    <?php if ($fasilitas): ?>
        <h3>Fasilitas Termasuk</h3>
        <ul class="fasilitas-list">
            <?php foreach ($fasilitas as $f): ?>
                <li><?= e($f) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

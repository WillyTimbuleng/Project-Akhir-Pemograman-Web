<?php
/**
 * Daftar Paket Wisata dengan filter tipe. [DINAMIS dari MySQL]
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$tipe_filter = (string) ($_GET['tipe'] ?? '');
$tipe_valid  = ['trip_3_pulau', 'diving', 'snorkeling', 'paket_kombo'];

if (in_array($tipe_filter, $tipe_valid, true)) {
    $stmt = $pdo->prepare('SELECT * FROM paket WHERE tersedia = 1 AND tipe = ? ORDER BY harga ASC');
    $stmt->execute([$tipe_filter]);
    $paket = $stmt->fetchAll();
} else {
    $tipe_filter = '';
    $paket = $pdo->query('SELECT * FROM paket WHERE tersedia = 1 ORDER BY harga ASC')->fetchAll();
}

$page_title = 'Paket Wisata';
require_once __DIR__ . '/includes/header.php';
?>

<h2 class="section-title">Paket Wisata Bunaken</h2>
<p class="text-center muted paket-note">Pilih paket yang sesuai dengan petualanganmu.</p>

<div class="filter-bar">
    <a class="filter-btn <?= $tipe_filter === '' ? 'aktif' : '' ?>" href="<?= e(base_url('paket.php')) ?>">Semua</a>
    <?php foreach ($tipe_valid as $t): ?>
        <a class="filter-btn <?= $tipe_filter === $t ? 'aktif' : '' ?>"
           href="<?= e(base_url('paket.php?tipe=' . $t)) ?>"><?= e(label_tipe($t)) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$paket): ?>
    <div class="panel text-center muted">Belum ada paket pada kategori ini.</div>
<?php else: ?>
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
                    <p class="card-desc"><?= e(mb_strimwidth($p['deskripsi'], 0, 110, '…')) ?></p>
                    <div class="card-foot">
                        <span class="harga"><?= rupiah($p['harga']) ?><small>/orang</small></span>
                        <a class="btn btn-sm" href="<?= e(base_url('booking.php?paket=' . $p['id'])) ?>">Pesan</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

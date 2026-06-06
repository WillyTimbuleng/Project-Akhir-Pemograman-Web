<?php
/**
 * Galeri Foto dengan filter kategori. [DINAMIS dari MySQL]
 * Filter dilakukan di sisi klien (JavaScript) untuk pengalaman cepat,
 * namun data tetap diambil dari database.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$galeri = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC')->fetchAll();

$kategori_label = [
    'underwater' => 'Bawah Laut',
    'pulau'      => 'Pulau & Pantai',
    'aktivitas'  => 'Aktivitas',
    'lainnya'    => 'Lainnya',
];

$page_title = 'Galeri Foto';
require_once __DIR__ . '/includes/header.php';
?>

<h2 class="section-title">Galeri Foto Bunaken</h2>
<p class="text-center galeri-note">Klik kategori untuk menyaring foto.</p>

<div class="filter-bar" data-filter-group>
    <button class="filter-btn aktif" type="button" data-filter="semua">Semua</button>
    <?php foreach ($kategori_label as $key => $label): ?>
        <button class="filter-btn" type="button" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
    <?php endforeach; ?>
</div>

<?php if (!$galeri): ?>
    <div class="panel text-center muted">Belum ada foto di galeri.</div>
<?php else: ?>
    <div class="galeri-grid" data-filter-items>
        <?php foreach ($galeri as $g): ?>
            <figure class="galeri-item" data-kategori="<?= e($g['kategori']) ?>">
                <img src="<?= e(img_url($g, 'galeri')) ?>" alt="<?= e($g['judul']) ?>" loading="lazy">
                <figcaption class="galeri-cap">
                    <strong><?= e($g['judul']) ?></strong>
                    <span class="tag"><?= e($kategori_label[$g['kategori']] ?? $g['kategori']) ?></span>
                    <?php if (!empty($g['deskripsi'])): ?>
                        <small><?= e($g['deskripsi']) ?></small>
                    <?php endif; ?>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <p class="text-center muted" data-filter-empty hidden>Tidak ada foto pada kategori ini.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

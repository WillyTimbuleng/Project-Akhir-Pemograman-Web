<?php
/**
 * Admin — Dashboard statistik.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$total_paket     = (int) $pdo->query('SELECT COUNT(*) FROM paket')->fetchColumn();
$total_galeri    = (int) $pdo->query('SELECT COUNT(*) FROM galeri')->fetchColumn();
$total_member    = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
$total_pemesanan = (int) $pdo->query('SELECT COUNT(*) FROM pemesanan')->fetchColumn();
$pemesanan_baru  = (int) $pdo->query("SELECT COUNT(*) FROM pemesanan WHERE status = 'pending'")->fetchColumn();
$pesan_baru      = (int) $pdo->query('SELECT COUNT(*) FROM pesan WHERE sudah_dibaca = 0')->fetchColumn();

// Pemesanan terbaru.
$terbaru = $pdo->query('
    SELECT pm.*, p.nama_paket
    FROM pemesanan pm
    LEFT JOIN paket p ON p.id = pm.paket_id
    ORDER BY pm.created_at DESC
    LIMIT 5
')->fetchAll();

$page_title = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<h2 class="section-title" style="margin-top:0">Dashboard</h2>

<div class="dashboard-wrap">
    <div class="stat-grid">
    <a class="stat-card" href="<?= e(base_url('admin/paket.php')) ?>">
        <div class="stat-num"><?= $total_paket ?></div>
        <div class="stat-label">Paket Wisata</div>
    </a>
    <a class="stat-card" href="<?= e(base_url('admin/galeri.php')) ?>">
        <div class="stat-num"><?= $total_galeri ?></div>
        <div class="stat-label">Foto Galeri</div>
    </a>
    <a class="stat-card" href="<?= e(base_url('admin/pemesanan.php')) ?>">
        <div class="stat-num"><?= $total_pemesanan ?></div>
        <div class="stat-label">Total Pemesanan</div>
    </a>
    <a class="stat-card" href="<?= e(base_url('admin/pemesanan.php')) ?>">
        <div class="stat-num"><?= $pemesanan_baru ?></div>
        <div class="stat-label">Pesanan Pending</div>
    </a>
    <a class="stat-card" href="<?= e(base_url('admin/pesan.php')) ?>">
        <div class="stat-num"><?= $pesan_baru ?></div>
        <div class="stat-label">Pesan Belum Dibaca</div>
    </a>
    <a class="stat-card" href="<?= e(base_url('admin/users.php')) ?>">
        <div class="stat-num"><?= $total_member ?></div>
        <div class="stat-label">Member Terdaftar</div>
    </a>
</div>

<div class="panel">
    <h3>Pemesanan Terbaru</h3>
    <?php if (!$terbaru): ?>
        <p class="muted">Belum ada pemesanan.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Tanggal</th><th>Pemesan</th><th>Paket</th><th>Trip</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($terbaru as $t): ?>
                        <?php [$label, $kelas] = status_pemesanan($t['status']); ?>
                        <tr>
                            <td><?= e(tgl_id($t['created_at'])) ?></td>
                            <td><?= e($t['nama_pemesan']) ?></td>
                            <td><?= e($t['nama_paket'] ?? '—') ?></td>
                            <td><?= e(tgl_id($t['tanggal_trip'])) ?></td>
                            <td><?= rupiah($t['total_harga']) ?></td>
                            <td><span class="badge <?= e($kelas) ?>"><?= e($label) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="mt-2"><a href="<?= e(base_url('admin/pemesanan.php')) ?>">Kelola semua pemesanan &rarr;</a></p>
    <?php endif; ?>
</div>

    <div class="panel panel-blog">
        <h3>Blog</h3>
        <p>Tambahkan konten blog atau catatan khusus agar informasi lebih mudah terlihat di dashboard.</p>
        <p class="muted">Contoh: pengumuman terbaru, tips perjalanan, atau berita penting untuk admin.</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

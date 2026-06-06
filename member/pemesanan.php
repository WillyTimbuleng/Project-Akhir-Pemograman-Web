<?php
/**
 * Member — riwayat & status pemesanan milik member yang sedang login.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();
$user = current_user();

$stmt = $pdo->prepare('
    SELECT pm.*, p.nama_paket, p.tipe
    FROM pemesanan pm
    LEFT JOIN paket p ON p.id = pm.paket_id
    WHERE pm.user_id = ?
    ORDER BY pm.created_at DESC
');
$stmt->execute([$user['id']]);
$pemesanan = $stmt->fetchAll();

$page_title = 'Pesanan Saya';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="toolbar">
    <h2 class="section-title" style="margin:0">Pesanan Saya</h2>
    <a class="btn" href="<?= e(base_url('booking.php')) ?>">+ Pesan Paket Baru</a>
</div>

<?php if (!$pemesanan): ?>
    <div class="panel text-center">
        <p class="muted">Anda belum memiliki pemesanan.</p>
        <a class="btn" href="<?= e(base_url('paket.php')) ?>">Lihat Paket Wisata</a>
    </div>
<?php else: ?>
    <div class="panel">
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Tgl Pesan</th><th>Paket</th><th>Tanggal Trip</th><th>Orang</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pemesanan as $pm): ?>
                        <?php [$label, $kelas] = status_pemesanan($pm['status']); ?>
                        <tr>
                            <td><?= e(tgl_id($pm['created_at'])) ?></td>
                            <td><?= e($pm['nama_paket'] ?? '—') ?></td>
                            <td><?= e(tgl_id($pm['tanggal_trip'])) ?></td>
                            <td><?= (int) $pm['jumlah_orang'] ?></td>
                            <td><?= rupiah($pm['total_harga']) ?></td>
                            <td><span class="badge <?= e($kelas) ?>"><?= e($label) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

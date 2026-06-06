<?php
/**
 * Admin — kelola pemesanan: lihat daftar & ubah status.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

// Proses ubah status.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id     = (int) ($_POST['id'] ?? 0);
    $status = (string) ($_POST['status'] ?? '');
    $valid  = ['pending', 'dikonfirmasi', 'dibatalkan', 'selesai'];

    if ($id > 0 && in_array($status, $valid, true)) {
        $stmt = $pdo->prepare('UPDATE pemesanan SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        set_flash('sukses', 'Status pemesanan #' . $id . ' diperbarui menjadi "' . $status . '".');
    } else {
        set_flash('error', 'Data status tidak valid.');
    }
    header('Location: ' . base_url('admin/pemesanan.php'));
    exit;
}

$pemesanan = $pdo->query('
    SELECT pm.*, p.nama_paket
    FROM pemesanan pm
    LEFT JOIN paket p ON p.id = pm.paket_id
    ORDER BY pm.created_at DESC
')->fetchAll();

$status_opsi = ['pending' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi',
                'dibatalkan' => 'Dibatalkan', 'selesai' => 'Selesai'];

$page_title = 'Kelola Pemesanan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<h2 class="section-title" style="margin-top:0">Kelola Pemesanan</h2>

<div class="panel">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>#</th><th>Pemesan</th><th>Kontak</th><th>Paket</th><th>Trip</th><th>Org</th><th>Total</th><th>Status</th><th>Ubah</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pemesanan as $pm): ?>
                    <?php [$label, $kelas] = status_pemesanan($pm['status']); ?>
                    <tr>
                        <td><?= (int) $pm['id'] ?></td>
                        <td>
                            <?= e($pm['nama_pemesan']) ?>
                            <?php if (!$pm['user_id']): ?><br><small class="muted">tamu</small><?php endif; ?>
                            <?php if (!empty($pm['catatan'])): ?>
                                <br><small class="muted" title="<?= e($pm['catatan']) ?>"><?= e(mb_strimwidth($pm['catatan'], 0, 30, '…')) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><small><?= e($pm['email_pemesan']) ?><br><?= e($pm['no_hp']) ?></small></td>
                        <td><?= e($pm['nama_paket'] ?? '—') ?></td>
                        <td><?= e(tgl_id($pm['tanggal_trip'])) ?></td>
                        <td><?= (int) $pm['jumlah_orang'] ?></td>
                        <td><?= rupiah($pm['total_harga']) ?></td>
                        <td><span class="badge <?= e($kelas) ?>"><?= e($label) ?></span></td>
                        <td>
                            <form method="post" action="<?= e(base_url('admin/pemesanan.php')) ?>" class="status-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $pm['id'] ?>">
                                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <?php foreach ($status_opsi as $val => $lbl): ?>
                                        <option value="<?= e($val) ?>" <?= $pm['status'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <noscript><button class="btn btn-sm" type="submit">Simpan</button></noscript>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$pemesanan): ?>
                    <tr><td colspan="9" class="muted text-center">Belum ada pemesanan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

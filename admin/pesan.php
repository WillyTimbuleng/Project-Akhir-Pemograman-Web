<?php
/**
 * Admin — kelola pesan kontak: lihat, tandai dibaca, hapus.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id    = (int) ($_POST['id'] ?? 0);
    $aksi  = (string) ($_POST['aksi'] ?? '');

    if ($id > 0 && $aksi === 'baca') {
        $pdo->prepare('UPDATE pesan SET sudah_dibaca = 1 WHERE id = ?')->execute([$id]);
        set_flash('sukses', 'Pesan ditandai sudah dibaca.');
    } elseif ($id > 0 && $aksi === 'hapus') {
        $pdo->prepare('DELETE FROM pesan WHERE id = ?')->execute([$id]);
        set_flash('sukses', 'Pesan berhasil dihapus.');
    }
    header('Location: ' . base_url('admin/pesan.php'));
    exit;
}

$pesan = $pdo->query('SELECT * FROM pesan ORDER BY sudah_dibaca ASC, created_at DESC')->fetchAll();

$page_title = 'Kelola Pesan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<h2 class="section-title" style="margin-top:0">Pesan Masuk</h2>

<?php if (!$pesan): ?>
    <div class="panel text-center muted">Belum ada pesan masuk.</div>
<?php else: ?>
    <div class="pesan-list">
        <?php foreach ($pesan as $ps): ?>
            <div class="panel pesan-item <?= $ps['sudah_dibaca'] ? '' : 'belum-dibaca' ?>">
                <div class="pesan-head">
                    <div>
                        <strong><?= e($ps['subjek']) ?></strong>
                        <?php if (!$ps['sudah_dibaca']): ?><span class="badge badge-pending">Baru</span><?php endif; ?>
                        <br><small class="muted"><?= e($ps['nama']) ?> &lt;<?= e($ps['email']) ?>&gt; &middot; <?= e(tgl_id($ps['created_at'])) ?></small>
                    </div>
                    <div class="aksi-baris">
                        <?php if (!$ps['sudah_dibaca']): ?>
                            <form method="post" action="<?= e(base_url('admin/pesan.php')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $ps['id'] ?>">
                                <input type="hidden" name="aksi" value="baca">
                                <button class="btn btn-secondary btn-sm" type="submit">Tandai Dibaca</button>
                            </form>
                        <?php endif; ?>
                        <form method="post" action="<?= e(base_url('admin/pesan.php')) ?>" data-confirm="Hapus pesan ini?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $ps['id'] ?>">
                            <input type="hidden" name="aksi" value="hapus">
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
                <p class="pesan-isi"><?= nl2br(e($ps['isi_pesan'])) ?></p>
                <p><a class="btn btn-sm" href="mailto:<?= e($ps['email']) ?>?subject=Re: <?= e($ps['subjek']) ?>">Balas via Email</a></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

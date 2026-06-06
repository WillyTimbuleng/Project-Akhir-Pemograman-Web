<?php
/**
 * Admin — daftar paket dengan aksi Edit & Hapus (manajemen konten).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$paket = $pdo->query('SELECT * FROM paket ORDER BY created_at DESC')->fetchAll();

$page_title = 'Kelola Paket';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<div class="toolbar">
    <h2 class="section-title" style="margin:0">Kelola Paket</h2>
    <a class="btn" href="<?= e(base_url('admin/paket_form.php')) ?>">+ Tambah Paket</a>
</div>

<div class="panel">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>Gambar</th><th>Nama Paket</th><th>Tipe</th><th>Harga</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($paket as $p): ?>
                    <tr>
                        <td><img src="<?= e(img_url($p, 'paket')) ?>" alt="" width="64" height="42" style="object-fit:cover;border-radius:4px"></td>
                        <td><a href="<?= e(base_url('paket_detail.php?id=' . $p['id'])) ?>"><?= e($p['nama_paket']) ?></a></td>
                        <td><?= e(label_tipe($p['tipe'])) ?></td>
                        <td><?= rupiah($p['harga']) ?></td>
                        <td><?= (int) $p['kapasitas'] ?></td>
                        <td>
                            <?php if ($p['tersedia']): ?>
                                <span class="badge badge-selesai">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-batal">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="aksi-baris">
                                <a class="btn btn-secondary btn-sm" href="<?= e(base_url('admin/paket_form.php?id=' . $p['id'])) ?>">Edit</a>
                                <form method="post" action="<?= e(base_url('admin/paket_delete.php')) ?>"
                                      data-confirm="Hapus paket &quot;<?= e($p['nama_paket']) ?>&quot;? Pemesanan terkait juga akan terhapus.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$paket): ?>
                    <tr><td colspan="7" class="muted text-center">Belum ada paket.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

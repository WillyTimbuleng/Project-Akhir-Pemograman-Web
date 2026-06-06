<?php
/**
 * Admin — daftar foto galeri dengan aksi Edit & Hapus (manajemen konten).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$galeri = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC')->fetchAll();

$kategori_label = ['underwater' => 'Bawah Laut', 'pulau' => 'Pulau & Pantai',
                   'aktivitas' => 'Aktivitas', 'lainnya' => 'Lainnya'];

$page_title = 'Kelola Galeri';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<div class="toolbar">
    <h2 class="section-title" style="margin:0">Kelola Galeri</h2>
    <a class="btn" href="<?= e(base_url('admin/galeri_form.php')) ?>">+ Tambah Foto</a>
</div>

<div class="panel">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>Foto</th><th>Judul</th><th>Kategori</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($galeri as $g): ?>
                    <tr>
                        <td><img src="<?= e(img_url($g, 'galeri')) ?>" alt="" width="64" height="42" style="object-fit:cover;border-radius:4px"></td>
                        <td><?= e($g['judul']) ?></td>
                        <td><?= e($kategori_label[$g['kategori']] ?? $g['kategori']) ?></td>
                        <td>
                            <div class="aksi-baris">
                                <a class="btn btn-secondary btn-sm" href="<?= e(base_url('admin/galeri_form.php?id=' . $g['id'])) ?>">Edit</a>
                                <form method="post" action="<?= e(base_url('admin/galeri_delete.php')) ?>"
                                      data-confirm="Hapus foto &quot;<?= e($g['judul']) ?>&quot;?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$galeri): ?>
                    <tr><td colspan="4" class="muted text-center">Belum ada foto.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

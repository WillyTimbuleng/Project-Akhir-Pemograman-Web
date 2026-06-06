<?php
/**
 * Admin — form Tambah / Edit foto galeri (tampilan GET; simpan di galeri_save.php).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$mode_edit = $id > 0;

$foto = [
    'id' => 0, 'judul' => '', 'deskripsi' => '', 'nama_file' => '',
    'kategori' => 'underwater', 'warna' => '0a6e8c',
];

if ($mode_edit) {
    $stmt = $pdo->prepare('SELECT * FROM galeri WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('error', 'Foto tidak ditemukan.');
        header('Location: ' . base_url('admin/galeri.php'));
        exit;
    }
    $foto = $found;
}

if (!empty($_SESSION['old_input'])) {
    $foto = array_merge($foto, $_SESSION['old_input']);
    unset($_SESSION['old_input']);
}

$kategori_opsi = ['underwater' => 'Bawah Laut', 'pulau' => 'Pulau & Pantai',
                  'aktivitas' => 'Aktivitas', 'lainnya' => 'Lainnya'];

$page_title = $mode_edit ? 'Edit Foto' : 'Tambah Foto';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<p class="mt-2"><a href="<?= e(base_url('admin/galeri.php')) ?>">&larr; Kembali ke Galeri</a></p>

<div class="panel">
    <h2 class="section-title" style="margin-top:0"><?= $mode_edit ? 'Edit Foto' : 'Tambah Foto Baru' ?></h2>

    <div class="form-preview-wrap">
        <img class="form-preview" src="<?= e(img_url($foto, 'galeri')) ?>" alt="Pratinjau">
    </div>

    <form method="post" action="<?= e(base_url('admin/galeri_save.php')) ?>" enctype="multipart/form-data" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $foto['id'] ?>">

        <div class="form-group">
            <label for="judul">Judul Foto</label>
            <input id="judul" class="form-control" type="text" name="judul" value="<?= e($foto['judul']) ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" class="form-control" name="kategori">
                    <?php foreach ($kategori_opsi as $val => $label): ?>
                        <option value="<?= e($val) ?>" <?= $foto['kategori'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="warna">Warna Placeholder</label>
                <input id="warna" class="form-control" type="color" name="warna" value="#<?= e($foto['warna']) ?>" style="height:44px;padding:4px;max-width:120px">
            </div>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3"><?= e($foto['deskripsi']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="nama_file">File Foto <span class="form-hint">(opsional, JPG/PNG/WEBP, maks 2MB)</span></label>
            <input id="nama_file" class="form-control" type="file" name="nama_file" accept="image/*">
            <?php if ($mode_edit && $foto['nama_file'] !== ''): ?>
                <span class="form-hint">File saat ini: <?= e($foto['nama_file']) ?> (unggah baru untuk mengganti)</span>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit"><?= $mode_edit ? 'Simpan Perubahan' : 'Tambah Foto' ?></button>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/galeri.php')) ?>">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

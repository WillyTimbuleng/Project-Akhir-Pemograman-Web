<?php
/**
 * Admin — form Tambah / Edit paket (tampilan GET; penyimpanan di paket_save.php).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$mode_edit = $id > 0;

$paket = [
    'id' => 0, 'nama_paket' => '', 'tipe' => 'trip_3_pulau', 'deskripsi' => '',
    'durasi' => '1 Hari', 'harga' => 0, 'kapasitas' => 10, 'fasilitas' => '',
    'gambar' => '', 'warna' => '0a6e8c', 'tersedia' => 1,
];

if ($mode_edit) {
    $stmt = $pdo->prepare('SELECT * FROM paket WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('error', 'Paket tidak ditemukan.');
        header('Location: ' . base_url('admin/paket.php'));
        exit;
    }
    $paket = $found;
}

if (!empty($_SESSION['old_input'])) {
    $paket = array_merge($paket, $_SESSION['old_input']);
    unset($_SESSION['old_input']);
}

$tipe_opsi = ['trip_3_pulau' => 'Trip 3 Pulau', 'diving' => 'Diving',
              'snorkeling' => 'Snorkeling', 'paket_kombo' => 'Paket Kombo'];

$page_title = $mode_edit ? 'Edit Paket' : 'Tambah Paket';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<p class="mt-2"><a href="<?= e(base_url('admin/paket.php')) ?>">&larr; Kembali ke Daftar Paket</a></p>

<div class="panel">
    <h2 class="section-title" style="margin-top:0"><?= $mode_edit ? 'Edit Paket' : 'Tambah Paket Baru' ?></h2>

    <form method="post" action="<?= e(base_url('admin/paket_save.php')) ?>" enctype="multipart/form-data" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $paket['id'] ?>">

        <div class="form-group">
            <label for="nama_paket">Nama Paket</label>
            <input id="nama_paket" class="form-control" type="text" name="nama_paket" value="<?= e($paket['nama_paket']) ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tipe">Tipe</label>
                <select id="tipe" class="form-control" name="tipe">
                    <?php foreach ($tipe_opsi as $val => $label): ?>
                        <option value="<?= e($val) ?>" <?= $paket['tipe'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="durasi">Durasi</label>
                <input id="durasi" class="form-control" type="text" name="durasi" value="<?= e($paket['durasi']) ?>" placeholder="mis. 1 Hari" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="harga">Harga per Orang (Rp)</label>
                <input id="harga" class="form-control" type="number" name="harga" min="0" step="1000" value="<?= e((string) (int) $paket['harga']) ?>" required>
            </div>
            <div class="form-group">
                <label for="kapasitas">Kapasitas (orang)</label>
                <input id="kapasitas" class="form-control" type="number" name="kapasitas" min="1" value="<?= e((string) $paket['kapasitas']) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="4" required><?= e($paket['deskripsi']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="fasilitas">Fasilitas <span class="form-hint">(pisahkan dengan koma)</span></label>
            <input id="fasilitas" class="form-control" type="text" name="fasilitas" value="<?= e($paket['fasilitas']) ?>" placeholder="Perahu, Pemandu, Makan siang">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="warna">Warna Placeholder</label>
                <input id="warna" class="form-control" type="color" name="warna" value="#<?= e($paket['warna']) ?>" style="height:44px;padding:4px;max-width:120px">
                <span class="form-hint">Dipakai bila tidak mengunggah foto.</span>
            </div>
            <div class="form-group">
                <label for="gambar">Foto Paket <span class="form-hint">(opsional, JPG/PNG/WEBP, maks 2MB)</span></label>
                <input id="gambar" class="form-control" type="file" name="gambar" accept="image/*">
                <?php if ($mode_edit && $paket['gambar'] !== ''): ?>
                    <span class="form-hint">Foto saat ini: <?= e($paket['gambar']) ?> (unggah baru untuk mengganti)</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="check-inline">
                <input type="checkbox" name="tersedia" value="1" <?= $paket['tersedia'] ? 'checked' : '' ?>>
                Paket tersedia / aktif
            </label>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit"><?= $mode_edit ? 'Simpan Perubahan' : 'Tambah Paket' ?></button>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/paket.php')) ?>">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

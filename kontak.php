<?php
/**
 * Halaman Kontak — info + form pesan yang disimpan ke MySQL. [STATIS + DINAMIS]
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$user = current_user();
$form = [
    'nama'   => $user['nama'] ?? '',
    'email'  => $user['email'] ?? '',
    'subjek' => '',
    'isi'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form['nama']   = trim((string) ($_POST['nama'] ?? ''));
    $form['email']  = trim((string) ($_POST['email'] ?? ''));
    $form['subjek'] = trim((string) ($_POST['subjek'] ?? ''));
    $form['isi']    = trim((string) ($_POST['isi'] ?? ''));

    $errors = [];
    if ($form['nama'] === '')   { $errors[] = 'Nama wajib diisi.'; }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Email tidak valid.'; }
    if ($form['subjek'] === '') { $errors[] = 'Subjek wajib diisi.'; }
    if ($form['isi'] === '')    { $errors[] = 'Isi pesan wajib diisi.'; }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO pesan (nama, email, subjek, isi_pesan) VALUES (?, ?, ?, ?)');
        $stmt->execute([$form['nama'], $form['email'], $form['subjek'], $form['isi']]);
        set_flash('sukses', 'Terima kasih! Pesan Anda sudah kami terima dan akan segera dibalas.');
        header('Location: ' . base_url('kontak.php'));
        exit;
    }
    set_flash('error', implode(' ', $errors));
}

$page_title = 'Kontak';
require_once __DIR__ . '/includes/header.php';
?>

<h2 class="section-title">Hubungi Kami</h2>

<div class="kontak-grid">
    <div class="panel">
        <h3>Informasi Kontak</h3>
        <ul class="meta-list">
            <li><strong>Alamat</strong> Dermaga Marina, Manado, Sulawesi Utara</li>
            <li><strong>Telepon</strong> +62 853-9893-7495</li>
            <li><strong>Email</strong> willytimbuleng712@gmail.com</li>
            <li><strong>Email</strong> excelrkatuul@gmail.com</li>
            <li><strong>Jam Buka</strong> Setiap hari, 07.00 – 18.00 WITA</li>
        </ul>
        <p class="muted">Kirim pertanyaan, permintaan grup, atau masukan melalui formulir di samping.
        Pesan Anda akan tersimpan dan dibaca oleh admin kami.</p>
    </div>

    <div class="panel">
        <h3>Kirim Pesan</h3>
        <form method="post" action="<?= e(base_url('kontak.php')) ?>" data-validate>
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input id="nama" class="form-control" type="text" name="nama" value="<?= e($form['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" class="form-control" type="email" name="email" value="<?= e($form['email']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="subjek">Subjek</label>
                <input id="subjek" class="form-control" type="text" name="subjek" value="<?= e($form['subjek']) ?>" required>
            </div>
            <div class="form-group">
                <label for="isi">Pesan</label>
                <textarea id="isi" class="form-control" name="isi" rows="5" required><?= e($form['isi']) ?></textarea>
            </div>
            <button class="btn btn-block" type="submit">Kirim Pesan</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

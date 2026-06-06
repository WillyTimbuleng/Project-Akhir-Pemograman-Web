<?php
/**
 * Form Pemesanan paket wisata. [DINAMIS — simpan ke MySQL]
 * Bisa dipesan tanpa login (guest) maupun sebagai member.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$user = current_user();

// Ambil daftar paket tersedia untuk dropdown.
$daftar_paket = $pdo->query('SELECT id, nama_paket, harga, kapasitas, tipe FROM paket WHERE tersedia = 1 ORDER BY nama_paket ASC')->fetchAll();

// Paket yang dipilih lewat query (?paket=ID).
$paket_terpilih = (int) ($_GET['paket'] ?? 0);

// Nilai awal form.
$form = [
    'paket_id'     => $paket_terpilih,
    'nama_pemesan' => $user['nama'] ?? '',
    'email_pemesan'=> $user['email'] ?? '',
    'no_hp'        => '',
    'tanggal_trip' => '',
    'jumlah_orang' => 1,
    'catatan'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $form['paket_id']      = (int) ($_POST['paket_id'] ?? 0);
    $form['nama_pemesan']  = trim((string) ($_POST['nama_pemesan'] ?? ''));
    $form['email_pemesan'] = trim((string) ($_POST['email_pemesan'] ?? ''));
    $form['no_hp']         = trim((string) ($_POST['no_hp'] ?? ''));
    $form['tanggal_trip']  = trim((string) ($_POST['tanggal_trip'] ?? ''));
    $form['jumlah_orang']  = max(1, (int) ($_POST['jumlah_orang'] ?? 1));
    $form['catatan']       = trim((string) ($_POST['catatan'] ?? ''));

    // Validasi sisi server.
    $errors = [];
    $stmt = $pdo->prepare('SELECT * FROM paket WHERE id = ? AND tersedia = 1');
    $stmt->execute([$form['paket_id']]);
    $paket = $stmt->fetch();

    if (!$paket)                                  { $errors[] = 'Paket yang dipilih tidak valid.'; }
    if ($form['nama_pemesan'] === '')             { $errors[] = 'Nama pemesan wajib diisi.'; }
    if (!filter_var($form['email_pemesan'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Email tidak valid.'; }
    if ($form['no_hp'] === '')                    { $errors[] = 'Nomor HP wajib diisi.'; }
    if ($form['tanggal_trip'] === '' || strtotime($form['tanggal_trip']) === false) {
        $errors[] = 'Tanggal trip wajib diisi dengan benar.';
    } elseif (strtotime($form['tanggal_trip']) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Tanggal trip tidak boleh di masa lalu.';
    }
    if ($paket && $form['jumlah_orang'] > (int) $paket['kapasitas']) {
        $errors[] = 'Jumlah orang melebihi kapasitas paket (maks ' . (int) $paket['kapasitas'] . ').';
    }

    if (!$errors) {
        $total = (float) $paket['harga'] * $form['jumlah_orang'];
        $stmt = $pdo->prepare('
            INSERT INTO pemesanan
                (user_id, paket_id, nama_pemesan, email_pemesan, no_hp, tanggal_trip, jumlah_orang, total_harga, catatan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $user['id'] ?? null,
            $form['paket_id'],
            $form['nama_pemesan'],
            $form['email_pemesan'],
            $form['no_hp'],
            $form['tanggal_trip'],
            $form['jumlah_orang'],
            $total,
            $form['catatan'] !== '' ? $form['catatan'] : null,
        ]);

        set_flash('sukses', 'Pemesanan berhasil dikirim! Total ' . rupiah($total)
            . '. Tim kami akan segera mengonfirmasi pesanan Anda.');
        $tujuan = is_logged_in() ? 'member/pemesanan.php' : 'paket.php';
        header('Location: ' . base_url($tujuan));
        exit;
    }

    set_flash('error', implode(' ', $errors));
}

$page_title = 'Pesan Paket';
require_once __DIR__ . '/includes/header.php';
?>

<div class="panel panel-narrow">
    <h2 class="section-title" style="margin-top:0">Formulir Pemesanan</h2>

    <?php if (!is_logged_in()): ?>
        <p class="form-hint text-center">Anda memesan sebagai tamu. Punya akun?
            <a href="<?= e(base_url('login.php')) ?>">Masuk</a> untuk menyimpan riwayat pesanan.</p>
    <?php endif; ?>

    <form method="post" action="<?= e(base_url('booking.php')) ?>" data-validate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="paket_id">Paket Wisata</label>
            <select id="paket_id" class="form-control" name="paket_id" required>
                <option value="">— Pilih paket —</option>
                <?php foreach ($daftar_paket as $dp): ?>
                    <option value="<?= (int) $dp['id'] ?>"
                            data-harga="<?= (int) $dp['harga'] ?>"
                            data-kapasitas="<?= (int) $dp['kapasitas'] ?>"
                            <?= $form['paket_id'] === (int) $dp['id'] ? 'selected' : '' ?>>
                        <?= e($dp['nama_paket']) ?> — <?= rupiah($dp['harga']) ?>/orang
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_pemesan">Nama Lengkap</label>
            <input id="nama_pemesan" class="form-control" type="text" name="nama_pemesan"
                   value="<?= e($form['nama_pemesan']) ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email_pemesan">Email</label>
                <input id="email_pemesan" class="form-control" type="email" name="email_pemesan"
                       value="<?= e($form['email_pemesan']) ?>" required>
            </div>
            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input id="no_hp" class="form-control" type="tel" name="no_hp"
                       value="<?= e($form['no_hp']) ?>" placeholder="08xxxxxxxxxx" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal_trip">Tanggal Trip</label>
                <input id="tanggal_trip" class="form-control" type="date" name="tanggal_trip"
                       value="<?= e($form['tanggal_trip']) ?>" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label for="jumlah_orang">Jumlah Orang</label>
                <input id="jumlah_orang" class="form-control" type="number" name="jumlah_orang"
                       min="1" value="<?= (int) $form['jumlah_orang'] ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" class="form-control" name="catatan" rows="3"
                      placeholder="Permintaan khusus, lokasi penjemputan, dll."><?= e($form['catatan']) ?></textarea>
        </div>

        <div class="estimasi" data-estimasi hidden>
            Estimasi total: <strong data-estimasi-nilai>Rp 0</strong>
        </div>

        <button class="btn btn-block" type="submit">Kirim Pemesanan</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * Halaman pendaftaran akun member baru.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama     = trim((string) ($_POST['nama'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $ulangi   = (string) ($_POST['ulangi'] ?? '');

    $errors = [];
    if ($nama === '')  { $errors[] = 'Nama wajib diisi.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Email tidak valid.'; }
    if (strlen($password) < 6) { $errors[] = 'Kata sandi minimal 6 karakter.'; }
    if ($password !== $ulangi)  { $errors[] = 'Konfirmasi kata sandi tidak cocok.'; }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, "member")');
        $stmt->execute([$nama, $email, $hash]);

        // Login otomatis setelah daftar.
        $user = ['id' => $pdo->lastInsertId(), 'nama' => $nama, 'email' => $email, 'role' => 'member'];
        login_user($user);
        set_flash('sukses', 'Pendaftaran berhasil. Selamat datang, ' . $nama . '!');
        header('Location: ' . base_url('index.php'));
        exit;
    }

    set_flash('error', implode(' ', $errors));
}

$page_title = 'Daftar';
require_once __DIR__ . '/includes/header.php';
?>

<div class="panel panel-narrow">
    <h2 class="section-title" style="margin-top:0">Daftar Akun Member</h2>

    <form method="post" action="<?= e(base_url('register.php')) ?>" data-validate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input id="nama" class="form-control" type="text" name="nama" value="<?= e($nama) ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input id="password" class="form-control" type="password" name="password" data-min="6" required>
            <span class="form-hint">Minimal 6 karakter.</span>
        </div>
        <div class="form-group">
            <label for="ulangi">Ulangi Kata Sandi</label>
            <input id="ulangi" class="form-control" type="password" name="ulangi" required>
        </div>
        <button class="btn btn-block" type="submit">Daftar</button>
    </form>

    <p class="text-center mt-2 muted">Sudah punya akun?
        <a href="<?= e(base_url('login.php')) ?>">Masuk di sini</a>.</p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

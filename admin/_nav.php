<?php
/**
 * Sub-navigasi panel admin. Sertakan setelah header.php di setiap halaman admin.
 * Menandai tautan aktif berdasarkan nama file skrip saat ini.
 */
$current = basename($_SERVER['SCRIPT_NAME']);

$menu = [
    'dashboard.php' => 'Dashboard',
    'paket.php'     => 'Paket',
    'galeri.php'    => 'Galeri',
    'pemesanan.php' => 'Pemesanan',
    'pesan.php'     => 'Pesan',
    'users.php'     => 'Users',
];
?>
<nav class="admin-nav">
    <?php foreach ($menu as $file => $label): ?>
        <a class="<?= $current === $file ? 'aktif' : '' ?>"
           href="<?= e(base_url('admin/' . $file)) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

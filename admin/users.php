<?php
/**
 * Admin — daftar pengguna terdaftar (admin & member).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$users = $pdo->query('
    SELECT u.*, COUNT(pm.id) AS jumlah_pesan
    FROM users u
    LEFT JOIN pemesanan pm ON pm.user_id = u.id
    GROUP BY u.id
    ORDER BY u.role ASC, u.created_at DESC
')->fetchAll();

$page_title = 'Kelola Users';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_nav.php';
?>

<h2 class="section-title" style="margin-top:0">Pengguna Terdaftar</h2>

<div class="panel">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Pemesanan</th><th>Bergabung</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= e($u['nama']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge badge-konfirmasi">Admin</span>
                            <?php else: ?>
                                <span class="badge badge-selesai">Member</span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) $u['jumlah_pesan'] ?></td>
                        <td><?= e(tgl_id($u['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

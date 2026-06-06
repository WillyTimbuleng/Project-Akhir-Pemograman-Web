<?php
/**
 * Tentang Bunaken + Profil Anggota Kelompok. [HALAMAN STATIS]
 * Ganti data anggota di array $anggota sesuai kelompok masing-masing.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

// --- Data anggota kelompok (silakan sesuaikan) ---
$anggota = [
    ['nama' => 'Excel Rechy Katuuk',  'nim' => '240211060085', 'role' => 'Frontend & UI/UX', 'foto' => 'assets/img/team/excel.jpg'],
    ['nama' => 'Warraney Williliam Timbuleng',   'nim' => '240211060104', 'role' => 'Backend & Database', 'foto' => 'assets/img/team/william.jpg'],
];

$page_title = 'Tentang';
require_once __DIR__ . '/includes/header.php';
?>

<h2 class="section-title">Tentang Bunaken</h2>
<div class="prose prose-box" style="background: #fff; padding: 32px 30px; border-radius: 22px; border: 1px solid rgba(20,54,66,0.12); box-shadow: 0 20px 50px rgba(11,58,74,0.12);">
    <p><strong>Taman Nasional Bunaken</strong> adalah salah satu destinasi wisata bahari
    terbaik di dunia, terletak di Teluk Manado, Sulawesi Utara. Ditetapkan sebagai taman
    nasional pada tahun 1991, kawasan seluas sekitar 89.000 hektar ini mencakup lima pulau:
    Bunaken, Siladen, Manado Tua, Mantehage, dan Nain.</p>

    <p>Bunaken terkenal dengan <em>dinding karang</em> (reef wall) vertikal yang menjadi
    rumah bagi lebih dari 390 spesies terumbu karang dan ratusan spesies ikan. Air yang jernih
    dengan visibilitas tinggi menjadikannya surga bagi penyelam dan penggemar snorkeling dari
    seluruh dunia.</p>

    <p>Di dalam taman nasional, wisatawan dapat menikmati berbagai aktivitas seperti diving,
    snorkeling, serta melihat langsung keanekaragaman hayati laut yang menakjubkan. Bunaken
    juga dikenal sebagai pusat konservasi laut, di mana upaya pelestarian terumbu karang dan
    ekosistem pesisir menjadi prioritas.</p>

    <p>Melalui <strong>BunakenDive</strong>, kami menghadirkan informasi lengkap serta sistem
    pemesanan paket wisata secara online — agar siapa pun dapat dengan mudah merencanakan
    petualangan bahari mereka di Bunaken.</p>
</div>

<div class="divider"></div>

<h2 class="section-title">Profil Anggota Kelompok</h2>
<p class="text-center muted" style="color: #fff;">Kelompok mata kuliah Pemrograman Web</p>
<div class="member-grid">
    <?php foreach ($anggota as $a): ?>
        <div class="member-card">
            <div class="member-avatar">
                <?php if (!empty($a['foto'])): ?>
                    <img src="<?= e($a['foto']) ?>" alt="Foto <?= e($a['nama']) ?>">
                <?php else: ?>
                    <?= e(mb_substr($a['nama'], 0, 1)) ?>
                <?php endif; ?>
            </div>
            <h3><?= e($a['nama']) ?></h3>
            <p class="role"><?= e($a['role']) ?></p>
            <p class="nim">NIM: <?= e($a['nim']) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

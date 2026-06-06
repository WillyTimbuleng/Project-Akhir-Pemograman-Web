<?php
/**
 * Generator gambar dinamis bergaya bahari berupa SVG.
 * Tidak memerlukan file biner apa pun — dipakai sebagai gambar placeholder
 * untuk paket wisata & galeri ketika belum ada foto yang diunggah.
 *
 * Parameter (query string):
 *   judul    : teks utama (wajib)
 *   warna    : warna dasar hex tanpa '#', mis. 0a6e8c (opsional)
 *   kategori : tipe/kategori untuk memilih ikon (opsional)
 *   w, h     : ukuran piksel (opsional, default 480x320)
 *
 * Contoh: gambar.php?judul=Trip+3+Pulau&warna=0a6e8c&kategori=trip_3_pulau
 */

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: public, max-age=86400');

$judul    = trim((string) ($_GET['judul'] ?? 'Bunaken'));
$kategori = (string) ($_GET['kategori'] ?? '');
$warna    = preg_replace('/[^0-9a-fA-F]/', '', (string) ($_GET['warna'] ?? '0a6e8c'));
$w        = max(80, min(1200, (int) ($_GET['w'] ?? 480)));
$h        = max(80, min(900, (int) ($_GET['h'] ?? 320)));

if (strlen($warna) !== 6) {
    $warna = '0a6e8c';
}

/** Escape teks untuk konteks XML/SVG. */
function svg_text(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

/** Buat versi warna lebih gelap untuk gradien. */
function shade(string $hex, float $factor): string
{
    $r = (int) round(hexdec(substr($hex, 0, 2)) * $factor);
    $g = (int) round(hexdec(substr($hex, 2, 2)) * $factor);
    $b = (int) round(hexdec(substr($hex, 4, 2)) * $factor);
    return sprintf('%02x%02x%02x', min(255, $r), min(255, $g), min(255, $b));
}

/** Pecah judul menjadi beberapa baris agar muat di lebar gambar. */
function bungkus_baris(string $teks, int $maks_char): array
{
    $kata  = preg_split('/\s+/', $teks) ?: [];
    $baris = [];
    $kini  = '';
    foreach ($kata as $k) {
        $coba = $kini === '' ? $k : $kini . ' ' . $k;
        if (mb_strlen($coba) > $maks_char && $kini !== '') {
            $baris[] = $kini;
            $kini = $k;
        } else {
            $kini = $coba;
        }
    }
    if ($kini !== '') {
        $baris[] = $kini;
    }
    return array_slice($baris, 0, 3);
}

/** Pilih ikon emoji berdasarkan kategori/tipe. */
function ikon_kategori(string $k): string
{
    $map = [
        'trip_3_pulau' => "\u{1F3DD}",   // pulau
        'diving'       => "\u{1F93F}",   // diving mask
        'snorkeling'   => "\u{1F40B}",   // paus
        'paket_kombo'  => "\u{26F5}",    // perahu layar
        'underwater'   => "\u{1F420}",   // ikan tropis
        'pulau'        => "\u{1F3DD}",
        'aktivitas'    => "\u{1F3CA}",   // berenang
        'lainnya'      => "\u{1F30A}",   // ombak
    ];
    return $map[$k] ?? "\u{1F30A}";
}

$gelap = shade($warna, 0.5);
$muda  = shade($warna, 1.35);
$baris = bungkus_baris($judul, 22);
$ikon  = ikon_kategori($kategori);

$cx      = $w / 2;
$line_h  = 28;
$mulai_y = ($h * 0.62) - (count($baris) - 1) * $line_h / 2;

ob_start();
?>
<svg xmlns="http://www.w3.org/2000/svg" width="<?= $w ?>" height="<?= $h ?>" viewBox="0 0 <?= $w ?> <?= $h ?>" role="img">
  <defs>
    <linearGradient id="laut" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#<?= $muda ?>"/>
      <stop offset="55%" stop-color="#<?= $warna ?>"/>
      <stop offset="100%" stop-color="#<?= $gelap ?>"/>
    </linearGradient>
  </defs>

  <!-- Latar laut -->
  <rect width="<?= $w ?>" height="<?= $h ?>" fill="url(#laut)"/>

  <!-- Gelombang dekoratif -->
  <path d="M0 <?= (int) ($h * 0.30) ?> Q <?= $w * 0.25 ?> <?= (int) ($h * 0.24) ?> <?= $w * 0.5 ?> <?= (int) ($h * 0.30) ?> T <?= $w ?> <?= (int) ($h * 0.30) ?>"
        fill="none" stroke="#ffffff" stroke-width="2" opacity="0.18"/>
  <path d="M0 <?= (int) ($h * 0.38) ?> Q <?= $w * 0.25 ?> <?= (int) ($h * 0.32) ?> <?= $w * 0.5 ?> <?= (int) ($h * 0.38) ?> T <?= $w ?> <?= (int) ($h * 0.38) ?>"
        fill="none" stroke="#ffffff" stroke-width="2" opacity="0.12"/>

  <!-- Gelembung -->
  <circle cx="<?= (int) ($w * 0.18) ?>" cy="<?= (int) ($h * 0.7) ?>" r="6" fill="#ffffff" opacity="0.18"/>
  <circle cx="<?= (int) ($w * 0.24) ?>" cy="<?= (int) ($h * 0.78) ?>" r="4" fill="#ffffff" opacity="0.15"/>
  <circle cx="<?= (int) ($w * 0.82) ?>" cy="<?= (int) ($h * 0.66) ?>" r="7" fill="#ffffff" opacity="0.16"/>
  <circle cx="<?= (int) ($w * 0.88) ?>" cy="<?= (int) ($h * 0.76) ?>" r="4" fill="#ffffff" opacity="0.13"/>

  <!-- Ikon kategori -->
  <text x="<?= $cx ?>" y="<?= (int) ($h * 0.34) ?>" text-anchor="middle"
        font-size="<?= (int) min(96, $h * 0.30) ?>"><?= svg_text($ikon) ?></text>

  <!-- Judul -->
  <?php foreach ($baris as $i => $b): ?>
  <text x="<?= $cx ?>" y="<?= (int) round($mulai_y + $i * $line_h) ?>" text-anchor="middle"
        font-family="'Segoe UI', Arial, sans-serif" font-size="22" font-weight="bold"
        fill="#ffffff" style="paint-order:stroke" stroke="#<?= $gelap ?>" stroke-width="0.6"><?= svg_text($b) ?></text>
  <?php endforeach; ?>

  <!-- Label bawah -->
  <text x="<?= $cx ?>" y="<?= $h - 18 ?>" text-anchor="middle"
        font-family="'Segoe UI', Arial, sans-serif" font-size="11" letter-spacing="4"
        fill="#ffffff" opacity="0.85">BUNAKENDIVE</text>
</svg>
<?php
echo ob_get_clean();

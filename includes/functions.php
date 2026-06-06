<?php
/**
 * Fungsi pembantu (helper) yang dipakai di seluruh aplikasi BunakenDive.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Ekstensi gambar yang diizinkan untuk upload. */
const EKSTENSI_GAMBAR = ['jpg', 'jpeg', 'png', 'webp'];

/** Ukuran maksimum upload gambar (byte). 2 MB. */
const MAKS_UPLOAD = 2 * 1024 * 1024;

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Format angka menjadi Rupiah. Contoh: 250000 -> "Rp 250.000".
 */
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * Format tanggal MySQL (Y-m-d / datetime) ke format Indonesia "d Mon Y".
 */
function tgl_id(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
              'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/* ----------------------------- Pesan flash ----------------------------- */

/**
 * Simpan pesan flash untuk ditampilkan pada permintaan berikutnya.
 *
 * @param string $tipe "sukses" | "error" | "info"
 */
function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'][] = ['tipe' => $tipe, 'pesan' => $pesan];
}

/**
 * Ambil sekaligus hapus seluruh pesan flash.
 *
 * @return array<int,array{tipe:string,pesan:string}>
 */
function get_flash(): array
{
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

/* ------------------------------- CSRF --------------------------------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verifikasi token CSRF; hentikan permintaan jika tidak valid.
 */
function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('Token CSRF tidak valid. Muat ulang halaman dan coba lagi.');
    }
}

/* --------------------------- URL & gambar ----------------------------- */

/**
 * Bangun URL relatif ke root aplikasi (folder tempat aplikasi dipasang).
 * Otomatis naik satu tingkat bila skrip berada di /admin atau /member.
 */
function base_url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if (str_ends_with($base, '/admin') || str_ends_with($base, '/member')) {
            $base = str_replace('\\', '/', dirname($base));
        }
        $base = rtrim($base, '/');
        if ($base === '/') {
            $base = '';
        }
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Tentukan URL gambar untuk sebuah baris paket / galeri.
 * Jika file gambar nyata tersedia di assets/images/<folder>/, pakai itu.
 * Bila tidak, jatuh ke generator SVG (gambar.php) memakai judul + warna baris.
 *
 * @param array<string,mixed> $row    Baris paket/galeri.
 * @param string              $folder "paket" | "galeri".
 */
function img_url(array $row, string $folder): string
{
    $file = $folder === 'paket'
        ? ($row['gambar'] ?? '')
        : ($row['nama_file'] ?? '');
    $file = (string) $file;

    if ($file !== '') {
        $path = __DIR__ . '/../assets/images/' . $folder . '/' . $file;
        if (is_file($path)) {
            return base_url('assets/images/' . $folder . '/' . rawurlencode($file));
        }
    }

    // Fallback ke SVG dinamis.
    $judul = $folder === 'paket'
        ? ($row['nama_paket'] ?? 'Paket')
        : ($row['judul'] ?? 'Galeri');
    $kategori = $folder === 'paket'
        ? ($row['tipe'] ?? '')
        : ($row['kategori'] ?? '');

    return base_url('gambar.php') . '?' . http_build_query([
        'judul'    => $judul,
        'warna'    => $row['warna'] ?? '0a6e8c',
        'kategori' => $kategori,
    ]);
}

/**
 * Label ramah untuk tipe paket.
 */
function label_tipe(string $tipe): string
{
    return [
        'trip_3_pulau' => 'Trip 3 Pulau',
        'diving'       => 'Diving',
        'snorkeling'   => 'Snorkeling',
        'paket_kombo'  => 'Paket Kombo',
    ][$tipe] ?? ucfirst($tipe);
}

/**
 * Label & kelas badge untuk status pemesanan.
 *
 * @return array{0:string,1:string} [label, kelas_css]
 */
function status_pemesanan(string $status): array
{
    return [
        'pending'      => ['Menunggu', 'badge-pending'],
        'dikonfirmasi' => ['Dikonfirmasi', 'badge-konfirmasi'],
        'dibatalkan'   => ['Dibatalkan', 'badge-batal'],
        'selesai'      => ['Selesai', 'badge-selesai'],
    ][$status] ?? [ucfirst($status), 'badge-pending'];
}

/**
 * Proses upload satu file gambar opsional.
 * Mengembalikan nama file baru bila sukses, '' bila tidak ada file,
 * atau melempar RuntimeException bila file tidak valid.
 *
 * @param array<string,mixed>|null $file   Entri dari $_FILES.
 * @param string                   $folder "paket" | "galeri".
 */
function simpan_upload(?array $file, string $folder): string
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal. Coba lagi.');
    }
    if ($file['size'] > MAKS_UPLOAD) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, EKSTENSI_GAMBAR, true)) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }
    if (getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('File yang diunggah bukan gambar yang valid.');
    }

    $dir = __DIR__ . '/../assets/images/' . $folder;
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $nama = $folder . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $nama)) {
        throw new RuntimeException('Tidak dapat menyimpan gambar ke server.');
    }
    return $nama;
}

/**
 * Hapus file gambar upload bila ada (abaikan bila file SVG/fallback).
 */
function hapus_gambar(?string $file, string $folder): void
{
    if (!$file) {
        return;
    }
    $path = __DIR__ . '/../assets/images/' . $folder . '/' . $file;
    if (is_file($path)) {
        @unlink($path);
    }
}

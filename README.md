# BunakenDive — Sistem Informasi Wisata Bahari Bunaken

Aplikasi web dinamis (sistem informasi) untuk promosi & pemesanan paket wisata
Taman Nasional Bunaken, Manado. Dibuat dengan **HTML, CSS, JavaScript, PHP &
MySQL tanpa framework apa pun** untuk tugas kelompok mata kuliah Pemrograman Web.

## Fitur

- **Halaman dinamis dari MySQL**: beranda, paket wisata, detail paket, galeri foto.
- **Halaman statis**: profil anggota kelompok (`tentang.php`).
- **Login/Logout** untuk **admin** & **member** (password di-hash bcrypt, proteksi CSRF).
- **Manajemen konten (CRUD)**: kelola paket & galeri di panel admin, lengkap dengan
  **upload gambar** nyata. Bila belum ada foto, tampil placeholder SVG dinamis.
- **Pemesanan online** paket (bisa tanpa login / sebagai member) + riwayat untuk member.
- **Kontak**: pengunjung mengirim pesan yang disimpan & dibaca admin.
- **Panel admin**: dashboard statistik, kelola pemesanan (ubah status), pesan, dan users.

## Aktor / Pengguna

| Aktor | Akses |
|-------|-------|
| **Pengunjung (Guest)** | Lihat info, galeri, paket; memesan tanpa akun; kirim pesan; daftar/login |
| **Member** | Semua akses guest + riwayat pemesanan pribadi |
| **Admin** | Semua akses member + CRUD paket & galeri, kelola pemesanan/pesan/users |

## Struktur Database (`bunaken_wisata`)

5 tabel: `users`, `paket`, `galeri`, `pemesanan`, `pesan`. Lihat
[`sql/bunaken_wisata.sql`](sql/bunaken_wisata.sql).

## Menjalankan Secara Lokal (XAMPP)

1. **Jalankan Apache & MySQL** dari XAMPP Control Panel.
2. **Import database**: buka phpMyAdmin → Import → pilih `sql/bunaken_wisata.sql`.
   Atau via terminal:
   ```
   "C:\xampp\mysql\bin\mysql.exe" -u root < sql\bunaken_wisata.sql
   ```
3. **Letakkan folder** ini di `C:\xampp\htdocs\bunaken` lalu buka
   `http://localhost/bunaken`.

   **Alternatif tanpa htdocs** (PHP built-in server) — dari folder proyek:
   ```
   php -S localhost:8000
   ```
   lalu buka `http://localhost:8000` (MySQL XAMPP tetap harus berjalan).

## Akun Demo

| Peran | Email | Password |
|-------|-------|----------|
| Admin | admin@bunakendive.test | admin123 |
| Member | member@bunakendive.test | member123 |

## Deploy ke Hosting (InfinityFree / 000WebHost)

1. Edit [`config/db.php`](config/db.php) → sesuaikan `DB_HOST`, `DB_NAME`,
   `DB_USER`, `DB_PASS` dengan kredensial dari panel hosting.
2. Import `sql/bunaken_wisata.sql` via phpMyAdmin hosting.
3. Upload semua file via File Manager / FTP.
4. Pastikan folder `assets/images/paket` & `assets/images/galeri` dapat ditulis
   (writable) agar fitur upload gambar berfungsi.

`base_url()` di `includes/functions.php` sudah dinamis sehingga aplikasi jalan baik
di sub-folder maupun root domain tanpa perubahan.

## Catatan Keamanan

- Semua query memakai **PDO prepared statement** (anti SQL injection).
- Semua output di-escape dengan `e()` (anti XSS).
- Form penting dilindungi **token CSRF** (`csrf_field()` / `verify_csrf()`).
- Halaman admin/member dijaga `require_admin()` / `require_login()`.

---
Proyek tugas kelompok — Pemrograman Web. © BunakenDive.

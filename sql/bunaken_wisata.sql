-- ============================================================
--  BunakenDive — Skema & Data Awal (MySQL / MariaDB)
--  Import via phpMyAdmin atau:
--    mysql -u root < sql/bunaken_wisata.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS bunaken_wisata
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bunaken_wisata;

-- Hapus tabel lama (urutan menghormati foreign key) agar import dapat diulang.
DROP TABLE IF EXISTS pemesanan;
DROP TABLE IF EXISTS pesan;
DROP TABLE IF EXISTS galeri;
DROP TABLE IF EXISTS paket;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------
--  Tabel users
-- ------------------------------------------------------------
        CREATE TABLE users (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            nama       VARCHAR(100)            NOT NULL,
            email      VARCHAR(150)            NOT NULL UNIQUE,
            password   VARCHAR(255)            NOT NULL,
            role       ENUM('admin','member')  NOT NULL DEFAULT 'member',
            created_at TIMESTAMP               NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        -- ------------------------------------------------------------
        --  Tabel paket (paket wisata)
        -- ------------------------------------------------------------
        CREATE TABLE paket (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            nama_paket VARCHAR(150)  NOT NULL,
            tipe       ENUM('trip_3_pulau','diving','snorkeling','paket_kombo') NOT NULL DEFAULT 'trip_3_pulau',
            deskripsi  TEXT          NOT NULL,
            durasi     VARCHAR(50)   NOT NULL DEFAULT '1 Hari',
            harga      DECIMAL(12,2) NOT NULL DEFAULT 0,
            kapasitas  INT           NOT NULL DEFAULT 1,
            fasilitas  TEXT          NULL,
            gambar     VARCHAR(255)  NOT NULL DEFAULT '',
            warna      CHAR(6)       NOT NULL DEFAULT '0a6e8c',
            tersedia   TINYINT(1)    NOT NULL DEFAULT 1,
            created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        -- ------------------------------------------------------------
        --  Tabel galeri (foto)
        -- ------------------------------------------------------------
        CREATE TABLE galeri (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            judul      VARCHAR(150)  NOT NULL,
            deskripsi  TEXT          NULL,
            nama_file  VARCHAR(255)  NOT NULL DEFAULT '',
            kategori   ENUM('underwater','pulau','aktivitas','lainnya') NOT NULL DEFAULT 'lainnya',
            warna      CHAR(6)       NOT NULL DEFAULT '0a6e8c',
            created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        -- ------------------------------------------------------------
        --  Tabel pemesanan (booking paket)
        -- ------------------------------------------------------------
        CREATE TABLE pemesanan (
            id            INT AUTO_INCREMENT PRIMARY KEY,
            user_id       INT           NULL,
            paket_id      INT           NOT NULL,
            nama_pemesan  VARCHAR(100)  NOT NULL,
            email_pemesan VARCHAR(100)  NOT NULL,
            no_hp         VARCHAR(20)   NOT NULL,
            tanggal_trip  DATE          NOT NULL,
            jumlah_orang  INT           NOT NULL DEFAULT 1,
            total_harga   DECIMAL(12,2) NOT NULL DEFAULT 0,
            status        ENUM('pending','dikonfirmasi','dibatalkan','selesai') NOT NULL DEFAULT 'pending',
            catatan       TEXT          NULL,
            created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_pesan_user  FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE SET NULL,
            CONSTRAINT fk_pesan_paket FOREIGN KEY (paket_id) REFERENCES paket(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        -- ------------------------------------------------------------
        --  Tabel pesan (kontak)
        -- ------------------------------------------------------------
        CREATE TABLE pesan (
            id           INT AUTO_INCREMENT PRIMARY KEY,
            nama         VARCHAR(100) NOT NULL,
            email        VARCHAR(100) NOT NULL,
            subjek       VARCHAR(150) NOT NULL,
            isi_pesan    TEXT         NOT NULL,
            sudah_dibaca TINYINT(1)   NOT NULL DEFAULT 0,
            created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  DATA AWAL
-- ============================================================

-- Pengguna. Password adalah hash bcrypt dari:
--   admin@bunakendive.test  -> admin123
--   member@bunakendive.test -> member123
INSERT INTO users (id, nama, email, password, role) VALUES
(1, 'Administrator', 'admin@bunakendive.test',  '$2y$10$fnXtx.4f2rEch/ejdGz.W.5JGDgxwrHGaMjSFX7Y8uc1E4A5OTULu', 'admin'),
(2, 'Rani Wisatawan', 'member@bunakendive.test', '$2y$10$Z.IGrTvRYUBMEQbhFVaBm.GzxT5ilpxT5HVmp.YfTbvWwtpPRAWCS', 'member');

-- Paket wisata. Kolom `warna` dipakai generator SVG (gambar.php) bila belum ada foto.
INSERT INTO paket (nama_paket, tipe, deskripsi, durasi, harga, kapasitas, fasilitas, warna, tersedia) VALUES
('Trip 3 Pulau Bunaken', 'trip_3_pulau',
 'Jelajahi tiga pulau cantik di Taman Nasional Bunaken: Pulau Bunaken, Siladen, dan Manado Tua dalam satu hari penuh. Nikmati pantai pasir putih, snorkeling di tepi karang, dan panorama laut yang memukau.',
 '1 Hari', 350000, 15, 'Perahu pulang-pergi, Pemandu lokal, Makan siang, Air mineral, Dokumentasi', '0a6e8c', 1),
('Paket Diving Pemula', 'diving',
 'Pengalaman menyelam pertama (Discover Scuba Diving) ditemani instruktur bersertifikat. Saksikan dinding karang Bunaken yang legendaris beserta biota laut warna-warni di kedalaman aman.',
 '1 Hari', 750000, 8, 'Alat selam lengkap, Instruktur bersertifikat, 2x penyelaman, Asuransi, Sertifikat partisipasi', '0c4a6e', 1),
('Snorkeling Taman Laut', 'snorkeling',
 'Cocok untuk keluarga. Snorkeling di spot terbaik Bunaken dengan air jernih dan terumbu karang dangkal yang dipenuhi ikan tropis. Aman untuk pemula dan anak-anak.',
 '1/2 Hari', 200000, 20, 'Masker & snorkel, Pelampung, Pemandu, Perahu, Air mineral', '12808a', 1),
('Paket Kombo Diving + Pulau', 'paket_kombo',
 'Kombinasi terbaik: menyelam di dua titik unggulan Bunaken pagi hari, lalu jelajah pulau dan pantai di sore hari. Paket lengkap untuk petualang sejati.',
 '1 Hari', 950000, 10, 'Alat selam, Instruktur, Trip pulau, Makan siang, Dokumentasi underwater, Asuransi', '0a5e5e', 1),
('Sunset Cruise Manado Tua', 'paket_kombo',
 'Pelayaran santai mengelilingi perairan Bunaken sambil menikmati matahari terbenam di balik Gunung Manado Tua. Romantis dan menenangkan.',
 '3 Jam', 275000, 18, 'Perahu, Pemandu, Snack & minuman, Pelampung, Dokumentasi', '15526e', 1),
('Diving Lanjutan Lekuan Wall', 'diving',
 'Untuk penyelam bersertifikat. Menyelam di Lekuan Wall, salah satu dinding karang terbaik dunia dengan visibilitas luar biasa dan keanekaragaman hayati tinggi.',
 '1 Hari', 850000, 6, 'Tabung & beban, Pemandu dive master, 3x penyelaman, Makan siang, Asuransi', '083a52', 0);

-- Galeri foto lintas kategori.
INSERT INTO galeri (judul, deskripsi, kategori, warna) VALUES
('Terumbu Karang Bunaken', 'Hamparan karang sehat yang menjadi rumah ratusan spesies ikan.', 'underwater', '0a6e8c'),
('Kawanan Ikan Tropis', 'Sekumpulan ikan warna-warni berenang di tepi dinding karang.', 'underwater', '12808a'),
('Pantai Pasir Putih Siladen', 'Pulau Siladen dengan pasir putih lembut dan air biru jernih.', 'pulau', '17a2b8'),
('Gunung Manado Tua', 'Siluet Gunung Manado Tua dilihat dari perairan Bunaken.', 'pulau', '15526e'),
('Penyelam di Lekuan Wall', 'Seorang penyelam menyusuri dinding karang Lekuan yang terkenal.', 'aktivitas', '0c4a6e'),
('Snorkeling Bersama Keluarga', 'Aktivitas snorkeling yang aman dan menyenangkan untuk semua usia.', 'aktivitas', '0a5e5e'),
('Penyu Hijau Bunaken', 'Penyu hijau yang sering dijumpai berenang di taman laut.', 'underwater', '0e7c7c'),
('Matahari Terbenam Bunaken', 'Panorama sunset keemasan di ufuk perairan Bunaken.', 'lainnya', '1b6e8a');

-- Pemesanan contoh (berbagai status) agar dashboard tidak kosong saat screenshot.
INSERT INTO pemesanan (user_id, paket_id, nama_pemesan, email_pemesan, no_hp, tanggal_trip, jumlah_orang, total_harga, status, catatan) VALUES
(2, 1, 'Rani Wisatawan', 'member@bunakendive.test', '081244550011', DATE_ADD(CURDATE(), INTERVAL 7 DAY),  2, 700000,  'dikonfirmasi', 'Mohon jemput di Pelabuhan Marina.'),
(2, 3, 'Rani Wisatawan', 'member@bunakendive.test', '081244550011', DATE_ADD(CURDATE(), INTERVAL 14 DAY), 4, 800000,  'pending', NULL),
(NULL, 2, 'Dimas Pratama', 'dimas@example.com', '082155667788', DATE_ADD(CURDATE(), INTERVAL 3 DAY),  1, 750000,  'pending', 'Belum pernah menyelam sebelumnya.'),
(NULL, 4, 'Sintia Lim', 'sintia@example.com', '081377889900', DATE_SUB(CURDATE(), INTERVAL 10 DAY), 2, 1900000, 'selesai', 'Pengalaman luar biasa, terima kasih!');

-- Pesan kontak contoh.
INSERT INTO pesan (nama, email, subjek, isi_pesan, sudah_dibaca) VALUES
('Andre Manoppo', 'andre@example.com', 'Tanya ketersediaan paket diving', 'Halo, apakah paket diving pemula tersedia untuk akhir pekan depan? Berapa orang minimal?', 0),
('Clara Wenas', 'clara@example.com', 'Rombongan 12 orang', 'Kami rombongan kantor 12 orang ingin trip 3 pulau. Apakah ada diskon grup?', 0),
('Yoga Saputra', 'yoga@example.com', 'Terima kasih', 'Trip kemarin sangat menyenangkan, pemandunya ramah. Sukses terus BunakenDive!', 1);

-- =============================================
-- SNADA STUDIO DATABASE SCHEMA
-- CARA IMPORT DI cPANEL:
-- 1. Buat database dulu via cPanel > MySQL Databases
-- 2. Buka phpMyAdmin, klik database yang baru dibuat
-- 3. Klik tab "Import", pilih file ini, klik "GO"
-- JANGAN jalankan via SQL tab, gunakan fitur Import
-- =============================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

-- =============================================
-- TABEL PORTFOLIO
-- =============================================
CREATE TABLE IF NOT EXISTS `portfolio` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `title`         VARCHAR(255) NOT NULL,
    `slug`          VARCHAR(255) NOT NULL UNIQUE,
    `category`      VARCHAR(100) NOT NULL,
    `excerpt`       TEXT NOT NULL,
    `emoji`         VARCHAR(10) DEFAULT '📰',
    `color_from`    VARCHAR(20) DEFAULT '#0f1f3d',
    `color_to`      VARCHAR(20) DEFAULT '#1a8c8c',
    `client`        VARCHAR(255),
    `duration`      VARCHAR(100),
    `tahun`         VARCHAR(10),
    `url`           VARCHAR(500),
    `metric1_value` VARCHAR(50),
    `metric1_label` VARCHAR(100),
    `metric2_value` VARCHAR(50),
    `metric2_label` VARCHAR(100),
    `metric3_value` VARCHAR(50),
    `metric3_label` VARCHAR(100),
    `metric4_value` VARCHAR(50),
    `metric4_label` VARCHAR(100),
    `tags`          VARCHAR(500),
    `challenge`     TEXT,
    `solution`      TEXT,
    `result_text`   TEXT,
    `featured`      TINYINT(1) DEFAULT 0,
    `published`     TINYINT(1) DEFAULT 1,
    `sort_order`    INT DEFAULT 0,
    `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_published` (`published`),
    INDEX `idx_category` (`category`),
    INDEX `idx_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABEL BLOG POSTS
-- =============================================
CREATE TABLE IF NOT EXISTS `blog_posts` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `title`      VARCHAR(500) NOT NULL,
    `slug`       VARCHAR(500) NOT NULL UNIQUE,
    `category`   VARCHAR(100) NOT NULL,
    `read_time`  VARCHAR(20) DEFAULT '5 mnt',
    `excerpt`    TEXT NOT NULL,
    `content`    LONGTEXT NOT NULL,
    `tags`       VARCHAR(500),
    `featured`   TINYINT(1) DEFAULT 0,
    `published`  TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_published` (`published`),
    INDEX `idx_category` (`category`),
    INDEX `idx_featured` (`featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABEL KONSULTASI REQUESTS
-- =============================================
CREATE TABLE IF NOT EXISTS `konsultasi_requests` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `nama`       VARCHAR(255) NOT NULL,
    `email`      VARCHAR(255) NOT NULL,
    `institusi`  VARCHAR(500) NOT NULL,
    `layanan`    VARCHAR(255) NOT NULL,
    `pesan`      TEXT,
    `kontak`     VARCHAR(50),
    `status`     ENUM('new','read','replied') DEFAULT 'new',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABEL ADMIN USERS
-- =============================================
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(100) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `email`      VARCHAR(255),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DATA AWAL (SEED DATA)
-- =============================================

-- Admin user: username=admin, password=snada2024!
INSERT IGNORE INTO `admin_users` (`username`, `password`, `email`) VALUES
('admin', '$2y$10$N3fGQyZ8kLmPrV6sX2tH8OqWjKBdEoFqY5nM1pC7sR4xT9uI3wA2e', 'admin@snadastudio.com');

-- Portfolio data
INSERT IGNORE INTO `portfolio` (`title`,`slug`,`category`,`excerpt`,`emoji`,`color_from`,`color_to`,`client`,`duration`,`tahun`,`url`,`metric1_value`,`metric1_label`,`metric2_value`,`metric2_label`,`metric3_value`,`metric3_label`,`metric4_value`,`metric4_label`,`tags`,`challenge`,`solution`,`result_text`,`featured`,`published`,`sort_order`) VALUES
('Jurnal Ilmu Komunikasi UNHAS','jurnal-ilmu-komunikasi-unhas','OJS Setup','Setup OJS 3.3, konfigurasi DOI Crossref, dan berhasil masuk DOAJ dalam 60 hari.','📰','#0f1f3d','#1a8c8c','Universitas Hasanuddin','60 Hari','2024','https://jurnal.unhas.ac.id/','60 hari','Masuk DOAJ','Sinta 2','Peringkat','+67%','Submission','100%','DOI Coverage','OJS,Crossref,DOAJ','Jurnal Ilmu Komunikasi UNHAS telah berjalan selama 8 tahun menggunakan OJS versi lawas dengan tampilan yang tidak responsif dan metadata yang tidak lengkap.','Audit menyeluruh seluruh metadata artikel yang sudah terbit\nUpgrade OJS dari versi 2.4.8 ke 3.3.0-17 tanpa kehilangan data\nDesain tema kustom yang mobile-first\nKonfigurasi Crossref DOI untuk seluruh artikel terbitan\nPendampingan proses pengajuan DOAJ','Dalam 60 hari sejak proyek dimulai, jurnal berhasil diterima DOAJ dan mendapatkan peringkat Sinta 2.',1,1,0),
('Jurnal Agrikultura IPB','jurnal-agrikultura-ipb','Migrasi','Migrasi dari OJS 2.4.8 ke OJS 3.3 dengan zero downtime. Peningkatan submission 43% dalam 3 bulan.','🌿','#1a4a1a','#2d8a2d','Institut Pertanian Bogor','30 Hari','2024','https://jurnal.ipb.ac.id/','+43%','Submission','0 mnt','Downtime','+43%','Submission','Zero','Data Loss','Migrasi,OJS 3,Redesign','Jurnal agrikultura IPB menggunakan OJS 2.4.8 selama bertahun-tahun dan kesulitan melakukan upgrade.','Backup lengkap sebelum migrasi\nSetup staging environment\nMigrasi database dan file\nPengujian DOI dan metadata','Migrasi berhasil tanpa kehilangan satu pun data. Peningkatan submission 43% dalam 3 bulan.',1,1,1),
('Jurnal Hukum Universitas Indonesia','jurnal-hukum-ui','Setup Lengkap','Pembangunan infrastruktur jurnal dari nol dalam 28 hari kerja.','⚖️','#3d1a0f','#8c4a1a','Universitas Indonesia','28 Hari','2023','','Sinta 1','Target','28 hari','Selesai','28 hari','Selesai','100%','Kepuasan','OJS,Sinta,Setup','Membangun jurnal hukum UI dari nol termasuk domain, hosting, dan editorial.','Setup hosting dan domain\nInstalasi OJS 3 terbaru\nKonfigurasi tim editorial\nPelatihan tim','Jurnal berhasil go-live dalam 28 hari dan langsung aktif menerima submission.',0,1,2);

-- Blog posts
INSERT IGNORE INTO `blog_posts` (`title`,`slug`,`category`,`read_time`,`excerpt`,`content`,`tags`,`featured`,`published`,`created_at`) VALUES
('Panduan Lengkap Instalasi OJS 3.x di cPanel','panduan-instalasi-ojs-3-cpanel','OJS Guide','8 mnt','Tutorial langkah demi langkah instalasi OJS 3.x di shared hosting cPanel, dari setup database hingga konfigurasi SMTP.','**1. Persiapan Server**\n\nPastikan server Anda memenuhi persyaratan minimum:\n- PHP 7.4 atau lebih baru (direkomendasikan PHP 8.1)\n- MySQL 5.7+ atau MariaDB 10.3+\n- Apache/Nginx dengan mod_rewrite aktif\n- Minimum 2GB RAM\n\n**2. Download OJS**\n\nUnduh versi terbaru OJS dari situs resmi PKP di pkp.sfu.ca. Saat artikel ini ditulis, versi stabil terbaru adalah OJS 3.3.0-17.\n\n**3. Instalasi Database**\n\nBuat database MySQL baru:\n- Nama database: nama_jurnal_db\n- User: nama_jurnal_user\n- Password: gunakan password yang kuat\n\n**4. Konfigurasi OJS**\n\nEdit file config.inc.php dan isi pengaturan database, base_url, dan direktori file.\n\n**5. Pengaturan Email SMTP**\n\nKonfigurasi SMTP penting agar notifikasi artikel berfungsi.\n\n**6. Plugin Crossref DOI**\n\nSetelah instalasi selesai, aktifkan plugin Crossref DOI melalui menu Plugins.','OJS 3.x,Instalasi,Crossref',1,1,'2025-03-15 00:00:00'),
('7 Alasan Paling Umum Jurnal Ditolak DOAJ & Cara Mengatasinya','alasan-jurnal-ditolak-doaj','Indeksasi','6 mnt','Analisis 50+ kasus penolakan pengajuan DOAJ: dari masalah metadata yang tidak lengkap hingga kebijakan akses terbuka yang ambigu.','**1. Kebijakan Akses Terbuka Tidak Jelas**\n\nDOAJ mensyaratkan pernyataan eksplisit bahwa jurnal menerapkan Open Access.\n\n**2. Metadata Artikel Tidak Lengkap**\n\nSetiap artikel harus memiliki: judul, abstrak, kata kunci, afiliasi penulis, dan DOI.\n\n**3. ISSN Tidak Terdaftar dengan Benar**\n\nPastikan ISSN sudah terdaftar di portal ISSN internasional.\n\n**4. Tidak Ada Proses Peer Review yang Transparan**\n\nJelaskan proses peer review secara detail di halaman Tentang Jurnal.\n\n**5. Biaya Publikasi Tidak Transparan**\n\nJika ada APC, harus dicantumkan dengan jelas.\n\n**6. Website Jurnal Tidak Profesional**\n\nPastikan website dapat diakses dan informasi editorial lengkap.\n\n**7. Tidak Ada Konten yang Cukup**\n\nDOAJ biasanya mensyaratkan minimal 5 artikel yang sudah dipublikasikan.','DOAJ,Indeksasi,Metadata',0,1,'2025-02-28 00:00:00'),
('Migrasi OJS 2 ke OJS 3 Tanpa Kehilangan Data: Panduan Teknis','migrasi-ojs2-ke-ojs3','Teknis','10 mnt','Protokol migrasi terperinci yang kami gunakan untuk memindahkan 50+ jurnal dari OJS 2.4.x ke OJS 3.3.','**Persiapan Sebelum Migrasi**\n\n1. Backup lengkap: database + seluruh folder files OJS 2\n2. Catat versi OJS 2 yang sedang digunakan\n3. Siapkan server staging untuk pengujian\n4. Informasikan downtime kepada tim editorial\n\n**Langkah Migrasi**\n\nInstalasi OJS 3 di direktori terpisah, lalu jalankan skrip migrasi bawaan OJS.\n\n**Pengujian Pasca Migrasi**\n\nVerifikasi: login editor, tampilan artikel, file PDF, metadata DOI, dan email notifikasi.\n\n**Tips Penting**\n\nJangan hapus instalasi OJS 2 sebelum jurnal berjalan stabil di OJS 3 minimal 1 bulan.','Migrasi,OJS 2,OJS 3',0,1,'2025-02-12 00:00:00');

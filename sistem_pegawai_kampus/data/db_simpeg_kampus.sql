-- ============================================================
-- SIMPEG Kampus — Sistem Informasi Kepegawaian
-- Author  : Made Ryan Wiranatha
-- Version : 1.0.0
--
-- Cara import:
--   phpMyAdmin → Import → pilih file ini → Go
--   ATAU: mysql -u root -p < db_simpeg_kampus.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_simpeg_kampus
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_simpeg_kampus;

CREATE TABLE IF NOT EXISTS pegawai (
    id             INT          NOT NULL AUTO_INCREMENT,
    nip            VARCHAR(30)  NOT NULL UNIQUE,
    nama           VARCHAR(255) NOT NULL,
    jenis_kelamin  ENUM('L','P') NOT NULL DEFAULT 'L',
    jabatan        VARCHAR(100) NOT NULL,
    unit_kerja     VARCHAR(100) NOT NULL,
    status         ENUM('Aktif','Cuti','Pensiun','Resign') NOT NULL DEFAULT 'Aktif',
    pendidikan     VARCHAR(10),
    no_hp          VARCHAR(20),
    email          VARCHAR(100),
    alamat         TEXT,
    tgl_masuk      DATE         NOT NULL,
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Data Awal (Seed) ──────────────────────────────────────────────────
INSERT INTO pegawai (nip, nama, jenis_kelamin, jabatan, unit_kerja, status, pendidikan, no_hp, email, tgl_masuk) VALUES
('198501012010011001', 'Dr. Budi Santoso, M.T.',       'L', 'Dosen Tetap',        'Fakultas Teknik',    'Aktif',   'S3', '081234567801', 'budi.santoso@kampus.ac.id',   '2010-01-01'),
('197803152005012002', 'Prof. Siti Rahayu, Ph.D.',     'P', 'Dosen Tetap',        'Fakultas Teknik',    'Aktif',   'S3', '081234567802', 'siti.rahayu@kampus.ac.id',    '2005-01-15'),
('199002202015011003', 'Agus Purnomo, S.Kom., M.Cs.',  'L', 'Dosen Tetap',        'Fakultas Teknik',    'Aktif',   'S2', '081234567803', 'agus.purnomo@kampus.ac.id',   '2015-02-20'),
('198812052012012004', 'Dewi Kusuma, S.E., M.M.',      'P', 'Dosen Tetap',        'Fakultas Ekonomi',   'Aktif',   'S2', '081234567804', 'dewi.kusuma@kampus.ac.id',    '2012-05-01'),
('197506101998011005', 'Dr. Hendra Wijaya, S.H., M.H.','L', 'Dosen Tetap',        'Fakultas Hukum',     'Aktif',   'S3', '081234567805', 'hendra.wijaya@kampus.ac.id',  '1998-06-10'),
('199105152018012006', 'Rina Marlina, S.Si., M.Si.',   'P', 'Dosen Tetap',        'Fakultas MIPA',      'Aktif',   'S2', '081234567806', 'rina.marlina@kampus.ac.id',   '2018-05-15'),
('198807082013011007', 'Drs. Anton Susilo, M.Pd.',     'L', 'Dosen Tidak Tetap',  'Fakultas Ekonomi',   'Aktif',   'S2', '081234567807', 'anton.susilo@kampus.ac.id',   '2013-08-01'),
('199301202020012008', 'Fitri Handayani, S.Pd.',       'P', 'Dosen Luar Biasa',   'Fakultas MIPA',      'Aktif',   'S1', '081234567808', 'fitri.h@kampus.ac.id',        '2020-01-20'),
('198410122008011009', 'Bambang Setiawan, S.Kom.',     'L', 'Staf IT',            'UPT IT',             'Aktif',   'S1', '081234567809', 'bambang.s@kampus.ac.id',      '2008-10-12'),
('199207182019012010', 'Nurul Aini, A.Md.',            'P', 'Staf Administrasi',  'BAAK',               'Aktif',   'D3', '081234567810', 'nurul.aini@kampus.ac.id',     '2019-07-18'),
('198603252010011011', 'Rudi Hermawan, S.E.',           'L', 'Staf Keuangan',      'BAUK',               'Aktif',   'S1', '081234567811', 'rudi.h@kampus.ac.id',         '2010-03-25'),
('197912152003012012', 'Yuni Astuti, S.E., M.M.',      'P', 'Kepala Bagian',      'BAUK',               'Aktif',   'S2', '081234567812', 'yuni.astuti@kampus.ac.id',    '2003-12-15'),
('199508102022011013', 'Doni Prasetyo',                 'L', 'Security',           'Rektorat',           'Aktif',   'SMA/SMK', '081234567813', NULL,                      '2022-08-10'),
('198001202000011014', 'Sunarto, S.T.',                 'L', 'Staf IT',            'UPT IT',             'Pensiun', 'S1', '081234567814', 'sunarto@kampus.ac.id',        '2000-01-20'),
('199403052016012015', 'Lestari Wulandari, S.Sos.',    'P', 'Sekretaris',         'Rektorat',           'Aktif',   'S1', '081234567815', 'lestari.w@kampus.ac.id',      '2016-05-03'),
('199611282021011016', 'Fajar Nugroho, S.Kom.',        'L', 'Staf IT',            'UPT IT',             'Aktif',   'S1', '081234567816', 'fajar.n@kampus.ac.id',        '2021-11-28'),
('198709152009012017', 'Sri Wahyuni, S.E.',             'P', 'Staf Administrasi',  'Fakultas Teknik',    'Cuti',    'S1', '081234567817', 'sri.wahyuni@kampus.ac.id',    '2009-09-15'),
('196805201994011018', 'Prof. Sugiono, Ph.D.',          'L', 'Dosen Tetap',        'Fakultas Kedokteran','Aktif',   'S3', '081234567818', 'sugiono@kampus.ac.id',        '1994-05-20'),
('199209142017012019', 'Mira Susanti, A.Md.',           'P', 'Staf Administrasi',  'Perpustakaan',       'Aktif',   'D3', '081234567819', 'mira.s@kampus.ac.id',         '2017-09-14'),
('198402282007011020', 'Drs. Wahyu Utomo, M.M.',       'L', 'Kepala Bagian',      'BAAK',               'Aktif',   'S2', '081234567820', 'wahyu.utomo@kampus.ac.id',    '2007-02-28');

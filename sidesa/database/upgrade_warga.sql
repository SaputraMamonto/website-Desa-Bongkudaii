
USE `sidesa`;

-- =====================================================
--  Tabel warga (akun pemohon)
-- =====================================================
CREATE TABLE IF NOT EXISTS `warga` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nik` VARCHAR(20) NOT NULL UNIQUE,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `tempat_lahir` VARCHAR(50) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki','Perempuan') NOT NULL,
  `pekerjaan` VARCHAR(100) NOT NULL,
  `alamat` TEXT NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
--  Tambah kolom warga_id pada pengajuan_surat
--  (NULL artinya pengajuan tanpa login - tetap diizinkan)
-- =====================================================
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'pengajuan_surat'
               AND COLUMN_NAME = 'warga_id');
SET @sql := IF(@col = 0,
  'ALTER TABLE pengajuan_surat ADD COLUMN warga_id INT(11) NULL AFTER id, ADD INDEX idx_warga (warga_id)',
  'SELECT "kolom warga_id sudah ada" AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- =====================================================
--  Tabel dokumen pendukung (lampiran upload)
-- =====================================================
CREATE TABLE IF NOT EXISTS `dokumen_pengajuan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `pengajuan_id` INT(11) NOT NULL,
  `jenis_dokumen` VARCHAR(50) NOT NULL,
  `nama_file` VARCHAR(255) NOT NULL,
  `nama_asli` VARCHAR(255) NOT NULL,
  `ukuran` INT(11) NOT NULL,
  `mime_type` VARCHAR(80) NOT NULL,
  `diupload_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_pengajuan` (`pengajuan_id`),
  CONSTRAINT `fk_dok_pengajuan` FOREIGN KEY (`pengajuan_id`)
    REFERENCES `pengajuan_surat`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
--  Akun warga contoh (password: warga123)
-- =====================================================
INSERT IGNORE INTO `warga`
(`nik`,`nama_lengkap`,`tempat_lahir`,`tanggal_lahir`,`jenis_kelamin`,`pekerjaan`,`alamat`,`no_hp`,`email`,`password`) VALUES
('3201234567890099','Warga Demo','Bandung','1992-05-10','Laki-laki','Karyawan Swasta','RT 02 RW 03, Dusun Sukamaju','081299990099','warga@email.com',
 '$2b$10$fSRfCIJblP/SNvRCE6COVeJmmrkRprYcdZtvESAebCQXw.nl4L3/O');

CREATE DATABASE IF NOT EXISTS `sidesa` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sidesa`;

-- =====================================================
--  Tabel admin
-- =====================================================
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default login: admin / admin123
INSERT INTO `admin` (`nama`, `username`, `password`) VALUES
('Administrator Desa', 'admin', '$2b$10$VT6s5UelUq1Kmfp2APtIGuVIM.qqdpPT51ewxe9kfjjdsVtNbEQO.');

-- =====================================================
--  Tabel pengumuman
-- =====================================================
CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT NOT NULL,
  `kategori` VARCHAR(50) NOT NULL DEFAULT 'Umum',
  `tanggal` DATE NOT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pengumuman` (`judul`, `isi`, `kategori`, `tanggal`) VALUES
('Jadwal Kerja Bakti Bulanan', 'Diberitahukan kepada seluruh warga desa bahwa kerja bakti rutin akan dilaksanakan pada hari Minggu mendatang pukul 07.00 WIB. Lokasi titik kumpul di Balai Desa. Diharapkan kehadiran seluruh kepala keluarga.', 'Kegiatan', '2026-04-20'),
('Penyaluran Bantuan Pangan Non-Tunai', 'Penyaluran BPNT tahap kedua akan dilakukan di kantor desa mulai tanggal 28 April. Mohon membawa kartu identitas dan kartu keluarga untuk verifikasi.', 'Bantuan', '2026-04-18'),
('Posyandu Balita dan Lansia', 'Kegiatan posyandu rutin akan dilaksanakan setiap hari Rabu di Pos Kesehatan Desa. Pelayanan dimulai pukul 08.00 hingga 11.00 WIB.', 'Kesehatan', '2026-04-15'),
('Musyawarah Desa Perencanaan Pembangunan', 'Mengundang seluruh tokoh masyarakat dan perwakilan RT/RW untuk menghadiri Musrenbangdes pada tanggal 30 April di Aula Balai Desa.', 'Pemerintahan', '2026-04-10');

-- =====================================================
--  Tabel pengajuan surat
-- =====================================================
CREATE TABLE IF NOT EXISTS `pengajuan_surat` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nomor_pengajuan` VARCHAR(30) NOT NULL,
  `jenis_surat` VARCHAR(50) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `nik` VARCHAR(20) NOT NULL,
  `tempat_lahir` VARCHAR(50) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki','Perempuan') NOT NULL,
  `pekerjaan` VARCHAR(100) NOT NULL,
  `alamat` TEXT NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `keperluan` TEXT NOT NULL,
  `data_tambahan` TEXT DEFAULT NULL,
  `status` ENUM('Menunggu','Diproses','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `catatan_admin` TEXT DEFAULT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_pengajuan` (`nomor_pengajuan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data contoh
INSERT INTO `pengajuan_surat`
(`nomor_pengajuan`,`jenis_surat`,`nama_lengkap`,`nik`,`tempat_lahir`,`tanggal_lahir`,`jenis_kelamin`,`pekerjaan`,`alamat`,`no_hp`,`keperluan`,`status`) VALUES
('SRT-20260420-001','Surat Keterangan Domisili','Budi Santoso','3201234567890001','Bandung','1985-06-12','Laki-laki','Wiraswasta','RT 02 RW 04, Dusun Mekar','081234567890','Persyaratan pembukaan rekening bank','Disetujui'),
('SRT-20260421-002','Surat Keterangan Tidak Mampu','Siti Aminah','3201234567890002','Garut','1990-11-23','Perempuan','Ibu Rumah Tangga','RT 01 RW 02, Dusun Maju','082345678901','Pengajuan beasiswa anak sekolah','Diproses'),
('SRT-20260422-003','Surat Keterangan Usaha','Ahmad Hidayat','3201234567890003','Tasikmalaya','1982-03-08','Laki-laki','Pedagang','RT 03 RW 01, Dusun Sejahtera','083456789012','Pengajuan kredit modal usaha','Menunggu');

-- =====================================================
--  Tabel profil desa (1 baris saja)
-- =====================================================
CREATE TABLE IF NOT EXISTS `profil_desa` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_desa` VARCHAR(100) NOT NULL,
  `kecamatan` VARCHAR(100) NOT NULL,
  `kabupaten` VARCHAR(100) NOT NULL,
  `provinsi` VARCHAR(100) NOT NULL,
  `kode_pos` VARCHAR(10) NOT NULL,
  `alamat_kantor` TEXT NOT NULL,
  `telepon` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `kepala_desa` VARCHAR(100) NOT NULL,
  `sejarah` TEXT,
  `visi` TEXT,
  `misi` TEXT,
  `jumlah_penduduk` INT(11) DEFAULT 0,
  `jumlah_kk` INT(11) DEFAULT 0,
  `luas_wilayah` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `profil_desa`
(`nama_desa`,`kecamatan`,`kabupaten`,`provinsi`,`kode_pos`,`alamat_kantor`,`telepon`,`email`,`kepala_desa`,`sejarah`,`visi`,`misi`,`jumlah_penduduk`,`jumlah_kk`,`luas_wilayah`) VALUES
('[Nama Desa]','[Kecamatan]','[Kabupaten]','[Provinsi]','00000','Jalan Raya Desa No. 1','(022) 0000-0000','desa@email.go.id','[Nama Kepala Desa]',
'Tuliskan sejarah singkat berdirinya desa pada bagian ini. Anda dapat mengubahnya melalui menu Profil Desa di dashboard admin.',
'Mewujudkan desa yang maju, mandiri, dan sejahtera berlandaskan gotong royong.',
'1. Meningkatkan pelayanan publik yang transparan dan akuntabel.\n2. Mendorong perekonomian warga melalui UMKM.\n3. Membangun infrastruktur desa yang merata.\n4. Melestarikan budaya dan kearifan lokal.',
2450, 712, '4,5 km²');

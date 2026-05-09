<?php
require_once __DIR__ . '/fungsi.php';
$profil = ambil_profil();
$halaman_aktif = $halaman_aktif ?? '';
$judul_halaman = $judul_halaman ?? 'Sistem Informasi Desa';
$warga = warga_aktif();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul_halaman ?> - <?= $profil['nama_desa'] ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="topbar">
    <div class="container topbar-inner">
        <span>📞 <?= $profil['telepon'] ?></span>
        <span>✉ <?= $profil['email'] ?></span>
        <span class="topbar-right"><?= date('l, j F Y') ?></span>
    </div>
</div>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <div class="brand-logo">
    <img src="assets/img/logo-desa.png" alt="Logo Desa">
</div>
            <div class="brand-text">
                <div class="brand-name">Pemerintah Desa <?= $profil['nama_desa'] ?></div>
                <div class="brand-sub">Kecamatan <?= $profil['kecamatan'] ?>, Kabupaten <?= $profil['kabupaten'] ?></div>
            </div>
        </div>

        <nav class="main-nav">
            <a href="index.php" class="<?= $halaman_aktif==='beranda'?'active':'' ?>">Beranda</a>
            <a href="profil.php" class="<?= $halaman_aktif==='profil'?'active':'' ?>">Profil Desa</a>
            <a href="pengumuman.php" class="<?= $halaman_aktif==='pengumuman'?'active':'' ?>">Pengumuman</a>
            <a href="pengajuan_surat.php" class="<?= $halaman_aktif==='surat'?'active':'' ?>">Pengajuan Surat</a>
            <a href="kontak.php" class="<?= $halaman_aktif==='kontak'?'active':'' ?>">Kontak</a>
            <?php if ($warga): ?>
                <a href="warga/index.php" class="btn-warga <?= $halaman_aktif==='akun'?'active':'' ?>">
                    <span class="avatar-mini"><?= strtoupper(substr($warga['nama_lengkap'],0,1)) ?></span>
                    Akun Saya
                </a>
            <?php else: ?>
                <a href="login_warga.php" class="btn-login">Login Warga</a>
            <?php endif; ?>
            <a href="admin/login.php" class="btn-admin">Admin</a>
        </nav>
    </div>
</header>

<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login_warga();
$warga = warga_aktif();
$profil = ambil_profil();
$menu_warga = $menu_warga ?? '';
$judul_halaman = $judul_halaman ?? 'Akun Saya';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul_halaman ?> - <?= $profil['nama_desa'] ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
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
    <img src="../assets/img/logo-desa.png" alt="Logo Desa">
</div>
            <div class="brand-text">
                <div class="brand-name">Pemerintah Desa <?= $profil['nama_desa'] ?></div>
                <div class="brand-sub">Portal Layanan Warga</div>
            </div>
        </div>
        <nav class="main-nav">
            <a href="../index.php">Beranda</a>
            <a href="../pengumuman.php">Pengumuman</a>
            <a href="index.php" class="btn-warga active">
                <span class="avatar-mini"><?= strtoupper(substr($warga['nama_lengkap'],0,1)) ?></span>
                Akun Saya
            </a>
        </nav>
    </div>
</header>

<section class="warga-banner">
    <div class="container">
        <div class="warga-greeting">
            <div class="avatar-besar"><?= strtoupper(substr($warga['nama_lengkap'],0,1)) ?></div>
            <div>
                <small>Halo,</small>
                <h1><?= $warga['nama_lengkap'] ?></h1>
                <small>NIK: <?= $warga['nik'] ?> &nbsp;•&nbsp; <?= $warga['no_hp'] ?></small>
            </div>
        </div>
    </div>
</section>

<div class="container warga-layout">
    <aside class="warga-sidebar">
        <a href="index.php" class="<?= $menu_warga==='dashboard'?'active':'' ?>">
            <span class="ico">◫</span> Dashboard
        </a>
        <a href="ajukan.php" class="<?= $menu_warga==='ajukan'?'active':'' ?>">
            <span class="ico">＋</span> Ajukan Surat Baru
        </a>
        <a href="riwayat.php" class="<?= $menu_warga==='riwayat'?'active':'' ?>">
            <span class="ico">≡</span> Riwayat Pengajuan
        </a>
        <a href="profil.php" class="<?= $menu_warga==='profil'?'active':'' ?>">
            <span class="ico">◉</span> Profil & Password
        </a>
        <a href="../logout_warga.php" class="logout-link">
            <span class="ico">⎋</span> Keluar
        </a>
    </aside>

    <main class="warga-main">
        <?php tampilkan_flash(); ?>

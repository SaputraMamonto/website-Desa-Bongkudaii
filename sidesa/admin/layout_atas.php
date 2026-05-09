<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();
$menu_aktif = $menu_aktif ?? '';
$judul_admin = $judul_admin ?? 'Dashboard';
$profil = ambil_profil();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul_admin ?> - Admin <?= $profil['nama_desa'] ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-layout">

<aside class="admin-sidebar">
    <div class="admin-brand">
        <div class="brand-logo">
    <img src="../assets/img/logo-desa.png" alt="Logo Desa">
</div>
        <div>
            <div class="brand-name">Admin Desa</div>
            <div class="brand-sub"><?= $profil['nama_desa'] ?></div>
        </div>
    </div>
    <nav class="admin-nav">
        <a href="index.php" class="<?= $menu_aktif==='dashboard'?'active':'' ?>">
            <span class="ico">◫</span> Dashboard
        </a>
        <a href="pengajuan.php" class="<?= $menu_aktif==='pengajuan'?'active':'' ?>">
            <span class="ico">✉</span> Pengajuan Surat
        </a>
        <a href="pengumuman.php" class="<?= $menu_aktif==='pengumuman'?'active':'' ?>">
            <span class="ico">◈</span> Pengumuman
        </a>
        <a href="warga.php" class="<?= $menu_aktif==='warga'?'active':'' ?>">
            <span class="ico">☻</span> Data Warga
        </a>
        <a href="profil.php" class="<?= $menu_aktif==='profil'?'active':'' ?>">
            <span class="ico">◉</span> Profil Desa
        </a>
        <a href="../index.php" target="_blank">
            <span class="ico">↗</span> Lihat Website
        </a>
        <a href="logout.php" class="logout-link">
            <span class="ico">⎋</span> Keluar
        </a>
    </nav>
</aside>

<main class="admin-main">
    <header class="admin-topbar">
        <h1><?= $judul_admin ?></h1>
        <div class="admin-user">
            <span>Halo, <strong><?= $_SESSION['admin_nama'] ?></strong></span>
        </div>
    </header>

    <div class="admin-content">
        <?php tampilkan_flash(); ?>

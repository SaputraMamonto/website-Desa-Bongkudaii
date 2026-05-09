<?php
$halaman_aktif = 'profil';
$judul_halaman = 'Profil Desa';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Profil Desa</h1>
        <p>Mengenal lebih dekat Desa <?= $profil['nama_desa'] ?></p>
    </div>
</section>

<section class="section">
    <div class="container two-col">
        <div class="card">
            <h2>Sejarah Singkat</h2>
            <p><?= nl2br($profil['sejarah']) ?></p>
        </div>
        <aside class="card card-info">
            <h3>Data Wilayah</h3>
            <table class="data-table">
                <tr><th>Nama Desa</th><td><?= $profil['nama_desa'] ?></td></tr>
                <tr><th>Kecamatan</th><td><?= $profil['kecamatan'] ?></td></tr>
                <tr><th>Kabupaten</th><td><?= $profil['kabupaten'] ?></td></tr>
                <tr><th>Provinsi</th><td><?= $profil['provinsi'] ?></td></tr>
                <tr><th>Kode Pos</th><td><?= $profil['kode_pos'] ?></td></tr>
                <tr><th>Kepala Desa</th><td><?= $profil['kepala_desa'] ?></td></tr>
                <tr><th>Luas Wilayah</th><td><?= $profil['luas_wilayah'] ?></td></tr>
                <tr><th>Penduduk</th><td><?= number_format($profil['jumlah_penduduk'],0,',','.') ?> jiwa</td></tr>
                <tr><th>Kepala Keluarga</th><td><?= number_format($profil['jumlah_kk'],0,',','.') ?> KK</td></tr>
            </table>
        </aside>
    </div>

    <div class="container two-col mt-3">
        <div class="card">
            <h2>Visi</h2>
            <p><?= nl2br($profil['visi']) ?></p>
        </div>
        <div class="card">
            <h2>Misi</h2>
            <p><?= nl2br($profil['misi']) ?></p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

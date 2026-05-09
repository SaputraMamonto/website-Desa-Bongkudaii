<?php
$halaman_aktif = 'kontak';
$judul_halaman = 'Kontak';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <p>Sampaikan pertanyaan, saran, atau aspirasi Anda kepada pemerintah desa.</p>
    </div>
</section>

<section class="section">
    <div class="container two-col">
        <div class="card">
            <h2>Informasi Kontak</h2>
            <ul class="info-list">
                <li><strong>Alamat Kantor</strong><br><?= $profil['alamat_kantor'] ?>, Kec. <?= $profil['kecamatan'] ?>, Kab. <?= $profil['kabupaten'] ?>, <?= $profil['provinsi'] ?> <?= $profil['kode_pos'] ?></li>
                <li><strong>Telepon</strong><br><?= $profil['telepon'] ?></li>
                <li><strong>Email</strong><br><?= $profil['email'] ?></li>
                <li><strong>Kepala Desa</strong><br><?= $profil['kepala_desa'] ?></li>
            </ul>

            <h3 class="mt-3">Jam Pelayanan</h3>
            <ul class="jam-pelayanan">
                <li><span>Senin &ndash; Kamis</span><span>08.00 &ndash; 15.00 WIB</span></li>
                <li><span>Jumat</span><span>08.00 &ndash; 11.00 WIB</span></li>
                <li><span>Sabtu &ndash; Minggu</span><span>Tutup</span></li>
            </ul>
        </div>

        <div class="card">
            <h2>Lokasi</h2>
            <<div class="card">
    <h2>Lokasi</h2>
    <div class="map-embed">
        <iframe
            <iframe
    src="https://maps.google.com/maps?q=0.7141316782838755, 124.37372259072056&z=17&output=embed"
    width="100%" height="380" style="border:0;" loading="lazy"></iframe>
            
    </div>
</div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

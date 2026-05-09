<?php
$halaman_aktif = 'beranda';
$judul_halaman = 'Beranda';
require_once __DIR__ . '/includes/header.php';

// Ambil 3 pengumuman terbaru
$pengumuman = $koneksi->query("SELECT * FROM pengumuman ORDER BY tanggal DESC, id DESC LIMIT 3");
?>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="hero-tag">Selamat Datang</span>
            <h1>Pemerintah Desa <?= $profil['nama_desa'] ?></h1>
            <p>Kami melayani warga dengan sepenuh hati melalui sistem informasi
               yang terbuka, cepat, dan dapat diakses dari mana saja.</p>
            <div class="hero-actions">
                <a href="pengajuan_surat.php" class="btn btn-primary">Ajukan Surat Online</a>
                <a href="profil.php" class="btn btn-outline">Profil Desa</a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-card">
                <div class="stat-num"><?= number_format($profil['jumlah_penduduk'],0,',','.') ?></div>
                <div class="stat-label">Jumlah Penduduk</div>
            </div>
            <div class="stat-card">
                <div class="stat-num"><?= number_format($profil['jumlah_kk'],0,',','.') ?></div>
                <div class="stat-label">Kepala Keluarga</div>
            </div>
            <div class="stat-card">
                <div class="stat-num"><?= $profil['luas_wilayah'] ?></div>
                <div class="stat-label">Luas Wilayah</div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Layanan Surat Online</h2>
            <p>Ajukan surat tanpa harus datang ke kantor desa. Cukup isi formulir,
               petugas akan memproses pengajuan Anda.</p>
        </div>
        <div class="layanan-grid">
            <div class="layanan-card">
                <div class="layanan-ico">🏠</div>
                <h3>Surat Keterangan Domisili</h3>
                <p>Untuk warga yang memerlukan bukti tempat tinggal di wilayah desa.</p>
                <a href="pengajuan_surat.php?jenis=domisili">Ajukan &rarr;</a>
            </div>
            <div class="layanan-card">
                <div class="layanan-ico">🪪</div>
                <h3>Pengantar KTP / KK</h3>
                <p>Surat pengantar untuk pembuatan atau perubahan KTP dan Kartu Keluarga.</p>
                <a href="pengajuan_surat.php?jenis=ktp">Ajukan &rarr;</a>
            </div>
            <div class="layanan-card">
                <div class="layanan-ico">🤝</div>
                <h3>Keterangan Tidak Mampu</h3>
                <p>SKTM untuk pengajuan beasiswa, bantuan sosial, atau keperluan lain.</p>
                <a href="pengajuan_surat.php?jenis=sktm">Ajukan &rarr;</a>
            </div>
            <div class="layanan-card">
                <div class="layanan-ico">🏪</div>
                <h3>Keterangan Usaha</h3>
                <p>Diterbitkan untuk warga yang memiliki usaha mikro atau menengah.</p>
                <a href="pengajuan_surat.php?jenis=usaha">Ajukan &rarr;</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <h2>Pengumuman Terbaru</h2>
            <p>Informasi resmi dari pemerintah desa untuk seluruh warga.</p>
        </div>
        <div class="pengumuman-list">
            <?php while ($p = $pengumuman->fetch_assoc()): ?>
            <article class="pengumuman-item">
                <div class="pengumuman-tanggal">
                    <span class="tgl"><?= date('d', strtotime($p['tanggal'])) ?></span>
                    <span class="bln"><?= strftime('%b', strtotime($p['tanggal'])) ?: date('M', strtotime($p['tanggal'])) ?></span>
                </div>
                <div class="pengumuman-isi">
                    <span class="kategori"><?= $p['kategori'] ?></span>
                    <h3><?= $p['judul'] ?></h3>
                    <p><?= mb_strimwidth(strip_tags($p['isi']), 0, 180, '...') ?></p>
                    <a href="pengumuman.php#p<?= $p['id'] ?>" class="link-baca">Baca selengkapnya &rarr;</a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-3">
            <a href="pengumuman.php" class="btn btn-outline">Lihat Semua Pengumuman</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Tentang Desa <?= $profil['nama_desa'] ?></h2>
        </div>
        <div class="tentang-grid">
            <div>
                <h3>Visi</h3>
                <p><?= nl2br($profil['visi']) ?></p>
            </div>
            <div>
                <h3>Misi</h3>
                <p><?= nl2br($profil['misi']) ?></p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

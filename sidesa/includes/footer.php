<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4>Tentang Desa</h4>
            <p>Pemerintah Desa <?= $profil['nama_desa'] ?> berkomitmen memberikan
               pelayanan publik yang transparan, cepat, dan ramah kepada seluruh
               warga masyarakat.</p>
        </div>
        <div>
            <h4>Tautan Cepat</h4>
            <ul>
                <li><a href="profil.php">Profil Desa</a></li>
                <li><a href="pengumuman.php">Pengumuman</a></li>
                <li><a href="pengajuan_surat.php">Pengajuan Surat</a></li>
                <li><a href="kontak.php">Kontak Kami</a></li>
            </ul>
        </div>
        <div>
            <h4>Kontak</h4>
            <p>
                <?= $profil['alamat_kantor'] ?><br>
                Kec. <?= $profil['kecamatan'] ?>, Kab. <?= $profil['kabupaten'] ?><br>
                <?= $profil['provinsi'] ?> &mdash; <?= $profil['kode_pos'] ?>
            </p>
            <p>Telp: <?= $profil['telepon'] ?><br>Email: <?= $profil['email'] ?></p>
        </div>
        <div>
            <h4>Jam Pelayanan</h4>
            <ul class="jam-pelayanan">
                <li><span>Senin &ndash; Kamis</span><span>08.00 &ndash; 15.00</span></li>
                <li><span>Jumat</span><span>08.00 &ndash; 11.00</span></li>
                <li><span>Sabtu &ndash; Minggu</span><span>Tutup</span></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>&copy; <?= date('Y') ?> Pemerintah Desa <?= $profil['nama_desa'] ?>. Hak cipta dilindungi.</span>
        </div>
    </div>
</footer>

</body>
</html>

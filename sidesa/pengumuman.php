<?php
$halaman_aktif = 'pengumuman';
$judul_halaman = 'Pengumuman';
require_once __DIR__ . '/includes/header.php';

$kategori_filter = isset($_GET['kategori']) ? bersihkan($_GET['kategori']) : '';
$cari = isset($_GET['q']) ? bersihkan($_GET['q']) : '';

$where = [];
if ($kategori_filter !== '') {
    $where[] = "kategori = '" . $koneksi->real_escape_string($kategori_filter) . "'";
}
if ($cari !== '') {
    $c = $koneksi->real_escape_string($cari);
    $where[] = "(judul LIKE '%$c%' OR isi LIKE '%$c%')";
}
$sql = "SELECT * FROM pengumuman" . (count($where)?' WHERE '.implode(' AND ',$where):'') . " ORDER BY tanggal DESC, id DESC";
$data = $koneksi->query($sql);

$kategori_list = $koneksi->query("SELECT DISTINCT kategori FROM pengumuman ORDER BY kategori ASC");
?>

<section class="page-banner">
    <div class="container">
        <h1>Pengumuman Desa</h1>
        <p>Informasi dan kabar resmi dari pemerintah desa.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="filter-bar" method="get">
            <input type="text" name="q" placeholder="Cari pengumuman..." value="<?= $cari ?>">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <?php while ($k = $kategori_list->fetch_assoc()): ?>
                    <option value="<?= $k['kategori'] ?>" <?= $kategori_filter===$k['kategori']?'selected':'' ?>><?= $k['kategori'] ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <?php if ($kategori_filter || $cari): ?>
                <a href="pengumuman.php" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </form>

        <div class="pengumuman-list">
            <?php if ($data->num_rows === 0): ?>
                <div class="empty-state">Tidak ada pengumuman yang sesuai.</div>
            <?php else: ?>
                <?php while ($p = $data->fetch_assoc()): ?>
                <article id="p<?= $p['id'] ?>" class="pengumuman-item">
                    <div class="pengumuman-tanggal">
                        <span class="tgl"><?= date('d', strtotime($p['tanggal'])) ?></span>
                        <span class="bln"><?= date('M', strtotime($p['tanggal'])) ?></span>
                    </div>
                    <div class="pengumuman-isi">
                        <span class="kategori"><?= $p['kategori'] ?></span>
                        <h3><?= $p['judul'] ?></h3>
                        <p><?= nl2br($p['isi']) ?></p>
                        <small class="text-muted">Dipublikasikan: <?= format_tanggal($p['tanggal']) ?></small>
                    </div>
                </article>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

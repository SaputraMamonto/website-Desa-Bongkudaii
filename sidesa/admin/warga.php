<?php
$menu_aktif = 'warga';
$judul_admin = 'Data Warga Terdaftar';
require_once __DIR__ . '/layout_atas.php';

$cari = bersihkan($_GET['q'] ?? '');
$where = '';
if ($cari) {
    $c = $koneksi->real_escape_string($cari);
    $where = "WHERE nama_lengkap LIKE '%$c%' OR nik LIKE '%$c%' OR no_hp LIKE '%$c%'";
}
$res = $koneksi->query("SELECT w.*,
                       (SELECT COUNT(*) FROM pengajuan_surat WHERE warga_id=w.id) AS jml_ajuan
                       FROM warga w $where ORDER BY w.dibuat_pada DESC");

$total_warga = $koneksi->query("SELECT COUNT(*) AS j FROM warga")->fetch_assoc()['j'];
?>

<div class="card">
    <div class="card-head">
        <h2>Daftar Warga (<?= $total_warga ?>)</h2>
    </div>
    <form class="filter-bar" method="get">
        <input type="text" name="q" placeholder="Cari nama/NIK/HP..." value="<?= $cari ?>">
        <button class="btn btn-primary">Cari</button>
        <?php if ($cari): ?><a href="warga.php" class="btn btn-outline">Reset</a><?php endif; ?>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>NIK</th><th>Nama</th><th>HP</th>
                <th>Pekerjaan</th><th>Pengajuan</th><th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($res->num_rows === 0): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada warga terdaftar.</td></tr>
            <?php else: while ($w = $res->fetch_assoc()): ?>
                <tr>
                    <td><code><?= $w['nik'] ?></code></td>
                    <td><?= $w['nama_lengkap'] ?><br><small class="text-muted"><?= $w['email'] ?: '-' ?></small></td>
                    <td><?= $w['no_hp'] ?></td>
                    <td><?= $w['pekerjaan'] ?></td>
                    <td><strong><?= $w['jml_ajuan'] ?></strong> ajuan</td>
                    <td><?= format_tanggal($w['dibuat_pada']) ?></td>
                </tr>
            <?php endwhile; endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout_bawah.php'; ?>

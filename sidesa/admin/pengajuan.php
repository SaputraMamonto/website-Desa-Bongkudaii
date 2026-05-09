<?php
$menu_aktif = 'pengajuan';
$judul_admin = 'Manajemen Pengajuan Surat';
require_once __DIR__ . '/layout_atas.php';

$f_status = bersihkan($_GET['status'] ?? '');
$f_jenis = bersihkan($_GET['jenis'] ?? '');
$cari = bersihkan($_GET['q'] ?? '');

$where = [];
if ($f_status) $where[] = "status='" . $koneksi->real_escape_string($f_status) . "'";
if ($f_jenis) $where[] = "jenis_surat='" . $koneksi->real_escape_string($f_jenis) . "'";
if ($cari) {
    $c = $koneksi->real_escape_string($cari);
    $where[] = "(nama_lengkap LIKE '%$c%' OR nik LIKE '%$c%' OR nomor_pengajuan LIKE '%$c%')";
}
$sql = "SELECT * FROM pengajuan_surat" . (count($where)?' WHERE '.implode(' AND ',$where):'') . " ORDER BY dibuat_pada DESC";
$data = $koneksi->query($sql);

$jenis_list = ['Surat Keterangan Domisili','Surat Pengantar KTP/KK','Surat Keterangan Tidak Mampu','Surat Keterangan Usaha'];
$status_list = ['Menunggu','Diproses','Disetujui','Ditolak'];
?>

<div class="card">
    <form class="filter-bar" method="get">
        <input type="text" name="q" placeholder="Cari nama / NIK / nomor..." value="<?= $cari ?>">
        <select name="status">
            <option value="">Semua Status</option>
            <?php foreach ($status_list as $s): ?>
                <option <?= $f_status===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <select name="jenis">
            <option value="">Semua Jenis</option>
            <?php foreach ($jenis_list as $j): ?>
                <option <?= $f_jenis===$j?'selected':'' ?>><?= $j ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Filter</button>
        <a href="pengajuan.php" class="btn btn-outline">Reset</a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>#</th><th>No. Pengajuan</th><th>Pemohon</th><th>NIK</th>
                <th>Jenis Surat</th><th>Tanggal</th><th>Status</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($data->num_rows === 0): ?>
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data.</td></tr>
            <?php else: $i=1; while ($r = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><code><?= $r['nomor_pengajuan'] ?></code></td>
                    <td><?= $r['nama_lengkap'] ?></td>
                    <td><?= $r['nik'] ?></td>
                    <td><?= $r['jenis_surat'] ?></td>
                    <td><?= format_tanggal($r['dibuat_pada']) ?></td>
                    <td><?= badge_status($r['status']) ?></td>
                    <td><a class="btn btn-sm btn-outline" href="pengajuan_detail.php?id=<?= $r['id'] ?>">Detail</a></td>
                </tr>
            <?php endwhile; endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout_bawah.php'; ?>

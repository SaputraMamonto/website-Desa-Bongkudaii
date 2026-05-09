<?php
$menu_warga = 'riwayat';
$judul_halaman = 'Riwayat Pengajuan';
require_once __DIR__ . '/_layout_atas.php';

$wid = $warga['id'];
$f_status = bersihkan($_GET['status'] ?? '');

$where = "warga_id = $wid";
if ($f_status) $where .= " AND status = '" . $koneksi->real_escape_string($f_status) . "'";

$res = $koneksi->query("SELECT p.*, (SELECT COUNT(*) FROM dokumen_pengajuan WHERE pengajuan_id=p.id) AS jml_dok
                        FROM pengajuan_surat p WHERE $where ORDER BY dibuat_pada DESC");
?>

<div class="card">
    <div class="card-head">
        <h2>Riwayat Pengajuan Saya</h2>
        <a href="ajukan.php" class="btn btn-primary btn-sm">+ Ajukan Baru</a>
    </div>

    <form class="filter-bar" method="get">
        <select name="status">
            <option value="">Semua Status</option>
            <?php foreach (['Menunggu','Diproses','Disetujui','Ditolak'] as $s): ?>
                <option <?= $f_status===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Filter</button>
        <?php if ($f_status): ?><a href="riwayat.php" class="btn btn-outline">Reset</a><?php endif; ?>
    </form>

    <?php if ($res->num_rows === 0): ?>
        <div class="empty-state">Belum ada pengajuan.</div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengajuan</th><th>Jenis Surat</th>
                    <th>Tanggal</th><th>Dokumen</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><code><?= $r['nomor_pengajuan'] ?></code></td>
                        <td><?= $r['jenis_surat'] ?></td>
                        <td><?= format_tanggal($r['dibuat_pada']) ?></td>
                        <td><?= $r['jml_dok'] ?> file</td>
                        <td><?= badge_status($r['status']) ?></td>
                        <td><a class="btn btn-sm btn-outline" href="detail.php?id=<?= $r['id'] ?>">Detail</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/_layout_bawah.php'; ?>

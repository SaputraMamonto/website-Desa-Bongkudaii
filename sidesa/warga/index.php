<?php
$menu_warga = 'dashboard';
$judul_halaman = 'Dashboard Warga';
require_once __DIR__ . '/_layout_atas.php';

// Statistik pengajuan warga ini
$wid = $warga['id'];
$total = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE warga_id=$wid")->fetch_assoc()['j'];
$menunggu = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE warga_id=$wid AND status='Menunggu'")->fetch_assoc()['j'];
$diproses = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE warga_id=$wid AND status='Diproses'")->fetch_assoc()['j'];
$disetujui = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE warga_id=$wid AND status='Disetujui'")->fetch_assoc()['j'];

$terbaru = $koneksi->prepare("SELECT * FROM pengajuan_surat WHERE warga_id=? ORDER BY dibuat_pada DESC LIMIT 5");
$terbaru->bind_param('i', $wid);
$terbaru->execute();
$res = $terbaru->get_result();
?>

<div class="stat-row">
    <div class="stat-box stat-blue">
        <div class="stat-num"><?= $total ?></div>
        <div class="stat-label">Total Pengajuan</div>
    </div>
    <div class="stat-box stat-yellow">
        <div class="stat-num"><?= $menunggu ?></div>
        <div class="stat-label">Menunggu</div>
    </div>
    <div class="stat-box stat-cyan">
        <div class="stat-num"><?= $diproses ?></div>
        <div class="stat-label">Diproses</div>
    </div>
    <div class="stat-box stat-green">
        <div class="stat-num"><?= $disetujui ?></div>
        <div class="stat-label">Disetujui</div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Pengajuan Terbaru</h2>
        <a href="ajukan.php" class="btn btn-primary btn-sm">+ Ajukan Surat Baru</a>
    </div>

    <?php if ($res->num_rows === 0): ?>
        <div class="empty-state">
            <p style="font-size:16px;margin-bottom:14px;">Anda belum pernah mengajukan surat.</p>
            <a href="ajukan.php" class="btn btn-primary">Buat Pengajuan Pertama</a>
        </div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>No. Pengajuan</th><th>Jenis Surat</th><th>Tanggal</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><code><?= $r['nomor_pengajuan'] ?></code></td>
                        <td><?= $r['jenis_surat'] ?></td>
                        <td><?= format_tanggal($r['dibuat_pada']) ?></td>
                        <td><?= badge_status($r['status']) ?></td>
                        <td><a class="btn btn-sm btn-outline" href="detail.php?id=<?= $r['id'] ?>">Detail</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <div class="text-right mt-2">
            <a href="riwayat.php" class="btn btn-outline btn-sm">Lihat Semua Riwayat &rarr;</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/_layout_bawah.php'; ?>

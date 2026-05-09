<?php
$menu_aktif = 'dashboard';
$judul_admin = 'Dashboard';
require_once __DIR__ . '/layout_atas.php';

$total = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat")->fetch_assoc()['j'];
$menunggu = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE status='Menunggu'")->fetch_assoc()['j'];
$diproses = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE status='Diproses'")->fetch_assoc()['j'];
$disetujui = $koneksi->query("SELECT COUNT(*) AS j FROM pengajuan_surat WHERE status='Disetujui'")->fetch_assoc()['j'];
$pengumuman_count = $koneksi->query("SELECT COUNT(*) AS j FROM pengumuman")->fetch_assoc()['j'];

$terbaru = $koneksi->query("SELECT * FROM pengajuan_surat ORDER BY dibuat_pada DESC LIMIT 5");

// Statistik per jenis surat
$per_jenis = $koneksi->query("SELECT jenis_surat, COUNT(*) AS j FROM pengajuan_surat GROUP BY jenis_surat");
?>

<div class="stat-row">
    <div class="stat-box stat-blue">
        <div class="stat-num"><?= $total ?></div>
        <div class="stat-label">Total Pengajuan</div>
    </div>
    <div class="stat-box stat-yellow">
        <div class="stat-num"><?= $menunggu ?></div>
        <div class="stat-label">Menunggu Verifikasi</div>
    </div>
    <div class="stat-box stat-cyan">
        <div class="stat-num"><?= $diproses ?></div>
        <div class="stat-label">Sedang Diproses</div>
    </div>
    <div class="stat-box stat-green">
        <div class="stat-num"><?= $disetujui ?></div>
        <div class="stat-label">Sudah Disetujui</div>
    </div>
    <div class="stat-box stat-dark">
        <div class="stat-num"><?= $pengumuman_count ?></div>
        <div class="stat-label">Pengumuman Terbit</div>
    </div>
</div>

<div class="admin-grid">
    <div class="card">
        <div class="card-head">
            <h2>Pengajuan Terbaru</h2>
            <a href="pengajuan.php" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pengajuan</th><th>Pemohon</th><th>Jenis</th>
                    <th>Tanggal</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($terbaru->num_rows === 0): ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada pengajuan.</td></tr>
                <?php else: ?>
                    <?php while ($r = $terbaru->fetch_assoc()): ?>
                    <tr>
                        <td><code><?= $r['nomor_pengajuan'] ?></code></td>
                        <td><?= $r['nama_lengkap'] ?></td>
                        <td><?= $r['jenis_surat'] ?></td>
                        <td><?= format_tanggal($r['dibuat_pada']) ?></td>
                        <td><?= badge_status($r['status']) ?></td>
                        <td><a class="btn btn-sm btn-outline" href="pengajuan_detail.php?id=<?= $r['id'] ?>">Detail</a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-head"><h2>Pengajuan per Jenis Surat</h2></div>
        <ul class="bar-list">
            <?php
            $max = 1;
            $rows = [];
            while ($r = $per_jenis->fetch_assoc()) { $rows[] = $r; if ($r['j'] > $max) $max = $r['j']; }
            if (empty($rows)): ?>
                <li class="text-muted">Belum ada data.</li>
            <?php else: foreach ($rows as $r):
                $persen = round(($r['j'] / $max) * 100); ?>
                <li>
                    <div class="bar-label"><span><?= $r['jenis_surat'] ?></span><strong><?= $r['j'] ?></strong></div>
                    <div class="bar-track"><div class="bar-fill" style="width: <?= $persen ?>%"></div></div>
                </li>
            <?php endforeach; endif; ?>
        </ul>
    </div>
</div>

<?php require_once __DIR__ . '/layout_bawah.php'; ?>

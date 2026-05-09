<?php
$halaman_aktif = 'surat';
$judul_halaman = 'Cek Status Pengajuan';
require_once __DIR__ . '/includes/fungsi.php';

$nomor = bersihkan($_GET['nomor'] ?? '');
$baru = isset($_GET['baru']);
$data = null;

if ($nomor !== '') {
    $stmt = $koneksi->prepare("SELECT * FROM pengajuan_surat WHERE nomor_pengajuan = ?");
    $stmt->bind_param('s', $nomor);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Status Pengajuan Surat</h1>
        <p>Pantau perkembangan pengajuan surat Anda.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($baru && $data): ?>
            <div class="alert alert-success">
                Pengajuan Anda berhasil dikirim. Simpan nomor pengajuan
                <strong><?= $data['nomor_pengajuan'] ?></strong> untuk pengecekan status.
            </div>
        <?php endif; ?>

        <form class="filter-bar" method="get">
            <input type="text" name="nomor" placeholder="Masukkan nomor pengajuan" value="<?= $nomor ?>" required>
            <button class="btn btn-primary" type="submit">Cek Status</button>
        </form>

        <?php if ($nomor && !$data): ?>
            <div class="alert alert-danger">Nomor pengajuan tidak ditemukan.</div>
        <?php elseif ($data): ?>
            <div class="card">
                <div class="status-head">
                    <div>
                        <small>Nomor Pengajuan</small>
                        <h2><?= $data['nomor_pengajuan'] ?></h2>
                    </div>
                    <div><?= badge_status($data['status']) ?></div>
                </div>

                <table class="data-table mt-3">
                    <tr><th>Jenis Surat</th><td><?= $data['jenis_surat'] ?></td></tr>
                    <tr><th>Nama Pemohon</th><td><?= $data['nama_lengkap'] ?></td></tr>
                    <tr><th>NIK</th><td><?= $data['nik'] ?></td></tr>
                    <tr><th>Tanggal Pengajuan</th><td><?= format_tanggal($data['dibuat_pada']) ?></td></tr>
                    <tr><th>Terakhir Diperbarui</th><td><?= format_tanggal($data['diperbarui_pada']) ?></td></tr>
                    <tr><th>Keperluan</th><td><?= $data['keperluan'] ?></td></tr>
                    <?php if ($data['catatan_admin']): ?>
                    <tr><th>Catatan dari Petugas</th><td><?= nl2br($data['catatan_admin']) ?></td></tr>
                    <?php endif; ?>
                </table>

                <div class="status-timeline mt-3">
                    <?php
                    $alur = ['Menunggu','Diproses','Disetujui'];
                    $idx = array_search($data['status'], $alur);
                    if ($data['status'] === 'Ditolak') $idx = -1;
                    foreach ($alur as $i => $s):
                        $aktif = ($idx >= $i) ? 'aktif' : '';
                    ?>
                        <div class="timeline-step <?= $aktif ?>">
                            <span class="dot"></span>
                            <span><?= $s ?></span>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($data['status'] === 'Ditolak'): ?>
                        <div class="timeline-step ditolak">
                            <span class="dot"></span><span>Ditolak</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$menu_aktif = 'pengajuan';
$judul_admin = 'Detail Pengajuan Surat';
require_once __DIR__ . '/layout_atas.php';

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['perbarui'])) {
    $status = bersihkan($_POST['status']);
    $catatan = bersihkan($_POST['catatan_admin']);
    $stmt = $koneksi->prepare("UPDATE pengajuan_surat SET status=?, catatan_admin=? WHERE id=?");
    $stmt->bind_param('ssi', $status, $catatan, $id);
    $stmt->execute();
    set_flash('success', 'Status pengajuan berhasil diperbarui.');
    header("Location: pengajuan_detail.php?id=$id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $stmt = $koneksi->prepare("DELETE FROM pengajuan_surat WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    set_flash('success', 'Pengajuan dihapus.');
    header('Location: pengajuan.php');
    exit;
}

$stmt = $koneksi->prepare("SELECT p.*, w.email AS warga_email FROM pengajuan_surat p
                          LEFT JOIN warga w ON w.id = p.warga_id WHERE p.id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r) { echo '<div class="alert alert-danger">Data tidak ditemukan.</div>'; require __DIR__.'/layout_bawah.php'; exit; }

$dok = $koneksi->query("SELECT * FROM dokumen_pengajuan WHERE pengajuan_id=$id ORDER BY id ASC");
?>

<a href="pengajuan.php" class="btn btn-outline btn-sm">&larr; Kembali</a>

<div class="admin-grid mt-2">
    <div class="card">
        <div class="card-head">
            <h2><?= $r['jenis_surat'] ?></h2>
            <?= badge_status($r['status']) ?>
        </div>
        <table class="data-table">
            <tr><th>Nomor Pengajuan</th><td><code><?= $r['nomor_pengajuan'] ?></code></td></tr>
            <tr><th>Nama Lengkap</th><td><?= $r['nama_lengkap'] ?></td></tr>
            <tr><th>NIK</th><td><?= $r['nik'] ?></td></tr>
            <tr><th>Tempat, Tgl Lahir</th><td><?= $r['tempat_lahir'] ?>, <?= format_tanggal($r['tanggal_lahir']) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= $r['jenis_kelamin'] ?></td></tr>
            <tr><th>Pekerjaan</th><td><?= $r['pekerjaan'] ?></td></tr>
            <tr><th>Alamat</th><td><?= $r['alamat'] ?></td></tr>
            <tr><th>No. HP</th><td><?= $r['no_hp'] ?></td></tr>
            <tr><th>Keperluan</th><td><?= nl2br($r['keperluan']) ?></td></tr>
            <?php if ($r['data_tambahan']): ?>
            <tr><th>Data Tambahan</th><td><?= nl2br($r['data_tambahan']) ?></td></tr>
            <?php endif; ?>
            <tr><th>Diajukan</th><td><?= format_tanggal($r['dibuat_pada']) ?></td></tr>
            <tr><th>Diperbarui</th><td><?= format_tanggal($r['diperbarui_pada']) ?></td></tr>
            <tr><th>Akun Warga</th><td><?= $r['warga_id'] ? '✓ Akun terdaftar' . ($r['warga_email']?' ('.$r['warga_email'].')':'') : '— Pengajuan tanpa akun' ?></td></tr>
        </table>

        <?php if ($dok->num_rows > 0): ?>
        <h3 class="mt-3">Dokumen Lampiran (<?= $dok->num_rows ?>)</h3>
        <ul class="dok-list">
            <?php while ($d = $dok->fetch_assoc()):
                $ico = strpos($d['mime_type'],'pdf')!==false?'📄':'🖼'; ?>
                <li>
                    <span class="dok-ico"><?= $ico ?></span>
                    <div class="dok-info">
                        <strong><?= $d['jenis_dokumen'] ?></strong>
                        <small><?= $d['nama_asli'] ?> &middot; <?= format_ukuran($d['ukuran']) ?></small>
                    </div>
                    <a href="../uploads/dokumen/<?= $d['nama_file'] ?>" target="_blank" class="btn btn-sm btn-outline">Lihat</a>
                </li>
            <?php endwhile; ?>
        </ul>
        <?php else: ?>
            <p class="text-muted mt-2">Tidak ada dokumen lampiran.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Verifikasi & Tindakan</h2>
        <form method="post" class="form-grid">
            <div class="form-row">
                <label>Ubah Status</label>
                <select name="status" required>
                    <?php foreach (['Menunggu','Diproses','Disetujui','Ditolak'] as $s): ?>
                        <option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Catatan untuk Pemohon</label>
                <textarea name="catatan_admin" rows="4" placeholder="Opsional. Akan ditampilkan saat pemohon mengecek status."><?= $r['catatan_admin'] ?></textarea>
            </div>
            <button type="submit" name="perbarui" class="btn btn-primary btn-block">Perbarui</button>
        </form>

        <hr class="sep">

        <form method="post" onsubmit="return confirm('Hapus pengajuan ini? Tindakan tidak dapat dibatalkan.');">
            <button type="submit" name="hapus" class="btn btn-danger btn-block">Hapus Pengajuan</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/layout_bawah.php'; ?>

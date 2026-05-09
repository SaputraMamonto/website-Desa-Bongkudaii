<?php
$menu_warga = 'riwayat';
$judul_halaman = 'Detail Pengajuan';
require_once __DIR__ . '/_layout_atas.php';

$id = (int)($_GET['id'] ?? 0);
$wid = $warga['id'];

$stmt = $koneksi->prepare("SELECT * FROM pengajuan_surat WHERE id=? AND warga_id=?");
$stmt->bind_param('ii', $id, $wid);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r) {
    echo '<div class="alert alert-danger">Pengajuan tidak ditemukan atau bukan milik Anda.</div>';
    require __DIR__ . '/_layout_bawah.php'; exit;
}

// Tambah dokumen baru jika status masih Menunggu
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['dokumen_baru']) && $r['status'] === 'Menunggu') {
    $folder = __DIR__ . '/../uploads/dokumen/';
    $izin_mime = ['image/jpeg','image/png','image/jpg','application/pdf'];
    $maks = 2 * 1024 * 1024;

    foreach ($_FILES['dokumen_baru']['name'] as $i => $nama) {
        if ($_FILES['dokumen_baru']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        if ($_FILES['dokumen_baru']['error'][$i] !== UPLOAD_ERR_OK) continue;
        if ($_FILES['dokumen_baru']['size'][$i] > $maks) continue;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['dokumen_baru']['tmp_name'][$i]);
        finfo_close($finfo);
        if (!in_array($mime, $izin_mime)) continue;

        $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
        $namaBaru = 'dok_' . $id . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($_FILES['dokumen_baru']['tmp_name'][$i], $folder . $namaBaru)) {
            $jdok = bersihkan($_POST['jenis_dokumen'][$i] ?? 'Lainnya');
            $size = $_FILES['dokumen_baru']['size'][$i];
            $stmt = $koneksi->prepare("INSERT INTO dokumen_pengajuan
                (pengajuan_id,jenis_dokumen,nama_file,nama_asli,ukuran,mime_type)
                VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('isssis', $id, $jdok, $namaBaru, $nama, $size, $mime);
            $stmt->execute();
        }
    }
    set_flash('success', 'Dokumen berhasil ditambahkan.');
    header("Location: detail.php?id=$id"); exit;
}

// Hapus dokumen
if (isset($_GET['hapus_dok']) && $r['status'] === 'Menunggu') {
    $did = (int)$_GET['hapus_dok'];
    $stmt = $koneksi->prepare("SELECT nama_file FROM dokumen_pengajuan WHERE id=? AND pengajuan_id=?");
    $stmt->bind_param('ii', $did, $id);
    $stmt->execute();
    $d = $stmt->get_result()->fetch_assoc();
    if ($d) {
        @unlink(__DIR__ . '/../uploads/dokumen/' . $d['nama_file']);
        $koneksi->query("DELETE FROM dokumen_pengajuan WHERE id=$did");
        set_flash('success', 'Dokumen dihapus.');
    }
    header("Location: detail.php?id=$id"); exit;
}

// Ambil dokumen
$dok = $koneksi->query("SELECT * FROM dokumen_pengajuan WHERE pengajuan_id=$id ORDER BY id ASC");
?>

<a href="riwayat.php" class="btn btn-outline btn-sm">&larr; Kembali ke Riwayat</a>

<div class="card mt-2">
    <div class="status-head">
        <div>
            <small>Nomor Pengajuan</small>
            <h2 style="border:0;padding:0;margin:0;"><?= $r['nomor_pengajuan'] ?></h2>
            <small><?= $r['jenis_surat'] ?></small>
        </div>
        <div><?= badge_status($r['status']) ?></div>
    </div>

    <div class="status-timeline mt-3">
        <?php
        $alur = ['Menunggu','Diproses','Disetujui'];
        $idx = array_search($r['status'], $alur);
        if ($r['status']==='Ditolak') $idx = -1;
        foreach ($alur as $i => $s):
            $aktif = ($idx >= $i) ? 'aktif' : ''; ?>
            <div class="timeline-step <?= $aktif ?>">
                <span class="dot"></span><span><?= $s ?></span>
            </div>
        <?php endforeach;
        if ($r['status']==='Ditolak'): ?>
            <div class="timeline-step ditolak"><span class="dot"></span><span>Ditolak</span></div>
        <?php endif; ?>
    </div>

    <table class="data-table mt-3">
        <tr><th>Tanggal Pengajuan</th><td><?= format_tanggal($r['dibuat_pada']) ?></td></tr>
        <tr><th>Terakhir Diperbarui</th><td><?= format_tanggal($r['diperbarui_pada']) ?></td></tr>
        <tr><th>Keperluan</th><td><?= nl2br($r['keperluan']) ?></td></tr>
        <?php if ($r['data_tambahan']): ?>
        <tr><th>Data Tambahan</th><td><?= nl2br($r['data_tambahan']) ?></td></tr>
        <?php endif; ?>
        <?php if ($r['catatan_admin']): ?>
        <tr><th>Catatan Petugas</th><td><div class="alert alert-info" style="margin:0;"><?= nl2br($r['catatan_admin']) ?></div></td></tr>
        <?php endif; ?>
    </table>
</div>

<div class="card mt-3">
    <div class="card-head">
        <h2>Dokumen Lampiran</h2>
        <span class="text-muted"><?= $dok->num_rows ?> file</span>
    </div>

    <?php if ($dok->num_rows === 0): ?>
        <div class="empty-state">Belum ada dokumen yang dilampirkan.</div>
    <?php else: ?>
        <ul class="dok-list">
            <?php while ($d = $dok->fetch_assoc()):
                $ico = strpos($d['mime_type'],'pdf')!==false?'📄':'🖼';
            ?>
                <li>
                    <span class="dok-ico"><?= $ico ?></span>
                    <div class="dok-info">
                        <strong><?= $d['jenis_dokumen'] ?></strong>
                        <small><?= $d['nama_asli'] ?> &middot; <?= format_ukuran($d['ukuran']) ?></small>
                    </div>
                    <a href="../uploads/dokumen/<?= $d['nama_file'] ?>" target="_blank" class="btn btn-sm btn-outline">Lihat</a>
                    <?php if ($r['status']==='Menunggu'): ?>
                    <a href="?id=<?= $id ?>&hapus_dok=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus dokumen ini?')">Hapus</a>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>

    <?php if ($r['status']==='Menunggu'): ?>
        <hr class="sep">
        <h3 style="margin-bottom:8px;">Tambah Dokumen</h3>
        <p class="text-muted">Selama status masih "Menunggu", Anda bisa menambah/mengurangi dokumen.</p>
        <form method="post" enctype="multipart/form-data" class="form-grid">
            <div class="upload-row">
                <select name="jenis_dokumen[]">
                    <option>Scan/Foto KTP</option>
                    <option>Scan/Foto KK</option>
                    <option>Surat Pengantar RT/RW</option>
                    <option>Foto Lokasi/Tempat Usaha</option>
                    <option>Lainnya</option>
                </select>
                <input type="file" name="dokumen_baru[]" accept=".jpg,.jpeg,.png,.pdf" required>
                <button type="submit" class="btn btn-sm btn-primary">Upload</button>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/_layout_bawah.php'; ?>

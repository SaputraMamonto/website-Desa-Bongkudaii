<?php
$menu_warga = 'ajukan';
$judul_halaman = 'Ajukan Surat Baru';
require_once __DIR__ . '/_layout_atas.php';

$jenis_list = [
    'Surat Keterangan Domisili',
    'Surat Pengantar KTP/KK',
    'Surat Keterangan Tidak Mampu',
    'Surat Keterangan Usaha',
];

// Persyaratan dokumen per jenis surat (saran ke warga)
$dok_wajib = [
    'Surat Keterangan Domisili'    => ['Scan/Foto KTP', 'Scan/Foto KK'],
    'Surat Pengantar KTP/KK'       => ['Scan/Foto KK', 'Surat Pengantar RT/RW'],
    'Surat Keterangan Tidak Mampu' => ['Scan/Foto KTP', 'Scan/Foto KK', 'Surat Pengantar RT/RW'],
    'Surat Keterangan Usaha'       => ['Scan/Foto KTP', 'Foto Lokasi/Tempat Usaha'],
];

$jenis_pre = bersihkan($_GET['jenis'] ?? '');
$errors = [];
$old = ['jenis_surat'=>$jenis_pre, 'keperluan'=>'', 'data_tambahan'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['jenis_surat']  = bersihkan($_POST['jenis_surat'] ?? '');
    $old['keperluan']    = bersihkan($_POST['keperluan'] ?? '');
    $old['data_tambahan']= bersihkan($_POST['data_tambahan'] ?? '');

    if (!in_array($old['jenis_surat'], $jenis_list)) $errors[] = 'Jenis surat tidak valid.';
    if ($old['keperluan'] === '') $errors[] = 'Keperluan wajib diisi.';

    // Validasi dokumen yang diupload
    $files = [];
    if (!empty($_FILES['dokumen']['name'][0])) {
        $izin_mime = ['image/jpeg','image/png','image/jpg','application/pdf'];
        $maks = 2 * 1024 * 1024; // 2 MB

        foreach ($_FILES['dokumen']['name'] as $i => $nama) {
            if ($_FILES['dokumen']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            if ($_FILES['dokumen']['error'][$i] !== UPLOAD_ERR_OK) {
                $errors[] = "Gagal mengupload \"$nama\".";
                continue;
            }
            if ($_FILES['dokumen']['size'][$i] > $maks) {
                $errors[] = "\"$nama\" melebihi 2 MB.";
                continue;
            }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['dokumen']['tmp_name'][$i]);
            finfo_close($finfo);
            if (!in_array($mime, $izin_mime)) {
                $errors[] = "\"$nama\" bukan format yang diizinkan (JPG/PNG/PDF).";
                continue;
            }
            $files[] = [
                'tmp'   => $_FILES['dokumen']['tmp_name'][$i],
                'nama'  => $nama,
                'mime'  => $mime,
                'size'  => $_FILES['dokumen']['size'][$i],
                'jenis' => bersihkan($_POST['jenis_dokumen'][$i] ?? 'Lainnya'),
            ];
        }
    }

    if (empty($errors)) {
        $nomor = buat_nomor_pengajuan();
        $stmt = $koneksi->prepare("INSERT INTO pengajuan_surat
            (warga_id,nomor_pengajuan,jenis_surat,nama_lengkap,nik,tempat_lahir,tanggal_lahir,
             jenis_kelamin,pekerjaan,alamat,no_hp,keperluan,data_tambahan)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issssssssssss',
            $warga['id'], $nomor, $old['jenis_surat'],
            $warga['nama_lengkap'], $warga['nik'], $warga['tempat_lahir'],
            $warga['tanggal_lahir'], $warga['jenis_kelamin'], $warga['pekerjaan'],
            $warga['alamat'], $warga['no_hp'],
            $old['keperluan'], $old['data_tambahan']);
        $stmt->execute();
        $pengajuan_id = $stmt->insert_id;

        // Simpan dokumen
        $folder = __DIR__ . '/../uploads/dokumen/';
        if (!is_dir($folder)) mkdir($folder, 0755, true);

        foreach ($files as $f) {
            $ext = strtolower(pathinfo($f['nama'], PATHINFO_EXTENSION));
            $namaBaru = 'dok_' . $pengajuan_id . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($f['tmp'], $folder . $namaBaru)) {
                $stmt2 = $koneksi->prepare("INSERT INTO dokumen_pengajuan
                    (pengajuan_id,jenis_dokumen,nama_file,nama_asli,ukuran,mime_type)
                    VALUES (?,?,?,?,?,?)");
                $stmt2->bind_param('isssis', $pengajuan_id, $f['jenis'], $namaBaru, $f['nama'], $f['size'], $f['mime']);
                $stmt2->execute();
            }
        }

        set_flash('success', 'Pengajuan berhasil dikirim. Nomor: <strong>' . $nomor . '</strong>');
        header('Location: detail.php?id=' . $pengajuan_id);
        exit;
    }
}
?>

<div class="card">
    <h2>Formulir Pengajuan Surat</h2>
    <p class="text-muted">Data pribadi otomatis terisi dari profil Anda. Periksa di menu <a href="profil.php">Profil</a> jika ada yang perlu diperbarui.</p>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali:</strong>
            <ul><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <div class="info-box">
        <strong>Data Pemohon (otomatis):</strong>
        <span><?= $warga['nama_lengkap'] ?> &middot; NIK <?= $warga['nik'] ?> &middot; <?= $warga['no_hp'] ?></span>
    </div>

    <form method="post" enctype="multipart/form-data" class="form-grid" id="formAjukan">
        <div class="form-row">
            <label>Jenis Surat <span class="req">*</span></label>
            <select name="jenis_surat" id="jenisSurat" required>
                <option value="">-- Pilih jenis surat --</option>
                <?php foreach ($jenis_list as $j): ?>
                    <option value="<?= $j ?>" <?= $old['jenis_surat']===$j?'selected':'' ?>><?= $j ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <label>Keperluan / Tujuan Surat <span class="req">*</span></label>
            <textarea name="keperluan" rows="3" required><?= $old['keperluan'] ?></textarea>
        </div>

        <div class="form-row">
            <label>Data Tambahan (opsional)</label>
            <textarea name="data_tambahan" rows="2" placeholder="Contoh: nama usaha, alamat usaha, jenis usaha..."><?= $old['data_tambahan'] ?></textarea>
        </div>

        <hr class="sep">

        <h3 style="margin-bottom:6px;">Lampiran Dokumen</h3>
        <p class="text-muted" style="margin-bottom:10px;">Format JPG/PNG/PDF, maksimal 2 MB per file. Lampirkan dokumen pendukung sesuai jenis surat.</p>

        <div id="syaratDokumen" class="info-box info-hint" style="<?= $old['jenis_surat']?'':'display:none;' ?>">
            <strong>Dokumen yang disarankan:</strong>
            <ul id="listSyarat"></ul>
        </div>

        <div id="uploadList">
            <div class="upload-row">
                <select name="jenis_dokumen[]">
                    <option>Scan/Foto KTP</option>
                    <option>Scan/Foto KK</option>
                    <option>Surat Pengantar RT/RW</option>
                    <option>Foto Lokasi/Tempat Usaha</option>
                    <option>Lainnya</option>
                </select>
                <input type="file" name="dokumen[]" accept=".jpg,.jpeg,.png,.pdf">
                <button type="button" class="btn btn-sm btn-outline btn-hapus-row">Hapus</button>
            </div>
        </div>
        <button type="button" class="btn btn-outline btn-sm" id="tambahFile">+ Tambah File</button>

        <div class="form-row mt-3">
            <button type="submit" class="btn btn-primary btn-block">Kirim Pengajuan</button>
        </div>
    </form>
</div>

<script>
const syarat = <?= json_encode($dok_wajib) ?>;
const sel = document.getElementById('jenisSurat');
const box = document.getElementById('syaratDokumen');
const list = document.getElementById('listSyarat');

function tampilkanSyarat() {
    const v = sel.value;
    if (syarat[v]) {
        list.innerHTML = syarat[v].map(s => '<li>' + s + '</li>').join('');
        box.style.display = 'block';
    } else {
        box.style.display = 'none';
    }
}
sel.addEventListener('change', tampilkanSyarat);
tampilkanSyarat();

document.getElementById('tambahFile').addEventListener('click', () => {
    const baris = document.querySelector('.upload-row').cloneNode(true);
    baris.querySelector('input[type=file]').value = '';
    document.getElementById('uploadList').appendChild(baris);
});
document.getElementById('uploadList').addEventListener('click', e => {
    if (e.target.classList.contains('btn-hapus-row')) {
        const rows = document.querySelectorAll('.upload-row');
        if (rows.length > 1) e.target.parentElement.remove();
        else e.target.parentElement.querySelector('input[type=file]').value = '';
    }
});
</script>

<?php require_once __DIR__ . '/_layout_bawah.php'; ?>

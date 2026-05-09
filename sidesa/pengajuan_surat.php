<?php
require_once __DIR__ . '/includes/fungsi.php';

// Jika sudah login, arahkan ke form versi warga (data terisi otomatis + bisa upload)
if (!empty($_SESSION['warga_id'])) {
    $param = !empty($_GET['jenis']) ? '?jenis=' . urlencode($_GET['jenis']) : '';
    header('Location: warga/ajukan.php' . $param);
    exit;
}

$halaman_aktif = 'surat';
$judul_halaman = 'Pengajuan Surat Online';

$jenis_map = [
    'domisili' => 'Surat Keterangan Domisili',
    'ktp'      => 'Surat Pengantar KTP/KK',
    'sktm'     => 'Surat Keterangan Tidak Mampu',
    'usaha'    => 'Surat Keterangan Usaha',
];

$jenis_terpilih = $_GET['jenis'] ?? '';
$jenis_default = $jenis_map[$jenis_terpilih] ?? '';

$errors = [];
$old = [
    'jenis_surat' => $jenis_default,
    'nama_lengkap'=>'', 'nik'=>'', 'tempat_lahir'=>'', 'tanggal_lahir'=>'',
    'jenis_kelamin'=>'', 'pekerjaan'=>'', 'alamat'=>'', 'no_hp'=>'',
    'keperluan'=>'', 'data_tambahan'=>''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) {
        $old[$k] = bersihkan($_POST[$k] ?? '');
    }

    if ($old['jenis_surat'] === '') $errors[] = 'Jenis surat wajib dipilih.';
    if ($old['nama_lengkap'] === '') $errors[] = 'Nama lengkap wajib diisi.';
    if (!preg_match('/^\d{16}$/', $old['nik'])) $errors[] = 'NIK harus 16 digit angka.';
    if ($old['tempat_lahir'] === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($old['tanggal_lahir'] === '') $errors[] = 'Tanggal lahir wajib diisi.';
    if (!in_array($old['jenis_kelamin'], ['Laki-laki','Perempuan'])) $errors[] = 'Jenis kelamin wajib dipilih.';
    if ($old['pekerjaan'] === '') $errors[] = 'Pekerjaan wajib diisi.';
    if ($old['alamat'] === '') $errors[] = 'Alamat wajib diisi.';
    if (!preg_match('/^\d{10,15}$/', $old['no_hp'])) $errors[] = 'No. HP harus 10-15 digit angka.';
    if ($old['keperluan'] === '') $errors[] = 'Keperluan wajib diisi.';

    if (empty($errors)) {
        $nomor = buat_nomor_pengajuan();
        $stmt = $koneksi->prepare("INSERT INTO pengajuan_surat
            (nomor_pengajuan,jenis_surat,nama_lengkap,nik,tempat_lahir,tanggal_lahir,
             jenis_kelamin,pekerjaan,alamat,no_hp,keperluan,data_tambahan)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssssssssss',
            $nomor, $old['jenis_surat'], $old['nama_lengkap'], $old['nik'],
            $old['tempat_lahir'], $old['tanggal_lahir'], $old['jenis_kelamin'],
            $old['pekerjaan'], $old['alamat'], $old['no_hp'],
            $old['keperluan'], $old['data_tambahan']);
        if ($stmt->execute()) {
            header('Location: cek_status.php?nomor=' . urlencode($nomor) . '&baru=1');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Pengajuan Surat Online</h1>
        <p>Isi formulir di bawah ini dengan data yang benar dan sesuai KTP.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="alert alert-info" style="max-width:1140px;margin:0 auto 20px;">
            <strong>Punya akun warga?</strong> <a href="login_warga.php">Login</a> agar data terisi otomatis dan bisa melampirkan dokumen pendukung &mdash; atau <a href="registrasi_warga.php">daftar gratis</a> sekarang.
        </div>
    </div>
    <div class="container two-col-form">
        <div class="card">
            <h2>Formulir Pengajuan</h2>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <strong>Terdapat kesalahan pada formulir:</strong>
                    <ul><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="form-row">
                    <label>Jenis Surat <span class="req">*</span></label>
                    <select name="jenis_surat" required>
                        <option value="">-- Pilih jenis surat --</option>
                        <?php foreach ($jenis_map as $v): ?>
                            <option value="<?= $v ?>" <?= $old['jenis_surat']===$v?'selected':'' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row two">
                    <div>
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="nama_lengkap" value="<?= $old['nama_lengkap'] ?>" required>
                    </div>
                    <div>
                        <label>NIK (16 digit) <span class="req">*</span></label>
                        <input type="text" name="nik" maxlength="16" pattern="\d{16}" value="<?= $old['nik'] ?>" required>
                    </div>
                </div>

                <div class="form-row two">
                    <div>
                        <label>Tempat Lahir <span class="req">*</span></label>
                        <input type="text" name="tempat_lahir" value="<?= $old['tempat_lahir'] ?>" required>
                    </div>
                    <div>
                        <label>Tanggal Lahir <span class="req">*</span></label>
                        <input type="date" name="tanggal_lahir" value="<?= $old['tanggal_lahir'] ?>" required>
                    </div>
                </div>

                <div class="form-row two">
                    <div>
                        <label>Jenis Kelamin <span class="req">*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option <?= $old['jenis_kelamin']==='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                            <option <?= $old['jenis_kelamin']==='Perempuan'?'selected':'' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label>Pekerjaan <span class="req">*</span></label>
                        <input type="text" name="pekerjaan" value="<?= $old['pekerjaan'] ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <label>Alamat Lengkap (RT/RW, Dusun) <span class="req">*</span></label>
                    <textarea name="alamat" rows="2" required><?= $old['alamat'] ?></textarea>
                </div>

                <div class="form-row">
                    <label>No. HP / WhatsApp <span class="req">*</span></label>
                    <input type="text" name="no_hp" pattern="\d{10,15}" value="<?= $old['no_hp'] ?>" required>
                </div>

                <div class="form-row">
                    <label>Keperluan / Tujuan Surat <span class="req">*</span></label>
                    <textarea name="keperluan" rows="3" required><?= $old['keperluan'] ?></textarea>
                </div>

                <div class="form-row">
                    <label>Data Tambahan (opsional)</label>
                    <textarea name="data_tambahan" rows="2" placeholder="Contoh: nama usaha, alamat usaha, jenis usaha, dsb."><?= $old['data_tambahan'] ?></textarea>
                </div>

                <div class="form-row">
                    <button type="submit" class="btn btn-primary btn-block">Kirim Pengajuan</button>
                </div>
            </form>
        </div>

        <aside class="card card-sidebar">
            <h3>Petunjuk Pengajuan</h3>
            <ol>
                <li>Pastikan data sesuai dengan KTP Anda.</li>
                <li>Setelah mengirim, simpan <strong>nomor pengajuan</strong> yang muncul.</li>
                <li>Pengajuan akan diverifikasi maksimal 1 hari kerja.</li>
                <li>Surat dapat diambil di kantor desa setelah status <em>Disetujui</em>.</li>
            </ol>

            <h3 class="mt-3">Cek Status Pengajuan</h3>
            <p>Sudah pernah mengajukan? Cek statusnya di sini.</p>
            <form action="cek_status.php" method="get" class="form-inline">
                <input type="text" name="nomor" placeholder="Contoh: SRT-20260420-001" required>
                <button class="btn btn-outline" type="submit">Cek</button>
            </form>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

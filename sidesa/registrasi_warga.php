<?php
require_once __DIR__ . '/includes/fungsi.php';

if (!empty($_SESSION['warga_id'])) {
    header('Location: warga/index.php');
    exit;
}

$errors = [];
$old = [
    'nik'=>'', 'nama_lengkap'=>'', 'tempat_lahir'=>'', 'tanggal_lahir'=>'',
    'jenis_kelamin'=>'', 'pekerjaan'=>'', 'alamat'=>'', 'no_hp'=>'', 'email'=>''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) $old[$k] = bersihkan($_POST[$k] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if (!preg_match('/^\d{16}$/', $old['nik'])) $errors[] = 'NIK harus 16 digit angka.';
    if ($old['nama_lengkap'] === '') $errors[] = 'Nama lengkap wajib diisi.';
    if ($old['tempat_lahir'] === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($old['tanggal_lahir'] === '') $errors[] = 'Tanggal lahir wajib diisi.';
    if (!in_array($old['jenis_kelamin'], ['Laki-laki','Perempuan'])) $errors[] = 'Jenis kelamin wajib dipilih.';
    if ($old['pekerjaan'] === '') $errors[] = 'Pekerjaan wajib diisi.';
    if ($old['alamat'] === '') $errors[] = 'Alamat wajib diisi.';
    if (!preg_match('/^\d{10,15}$/', $old['no_hp'])) $errors[] = 'No. HP harus 10-15 digit angka.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirmasi) $errors[] = 'Konfirmasi password tidak cocok.';

    // Cek NIK belum terdaftar
    if (empty($errors)) {
        $stmt = $koneksi->prepare("SELECT id FROM warga WHERE nik = ?");
        $stmt->bind_param('s', $old['nik']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'NIK ini sudah terdaftar. Silakan login.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $koneksi->prepare("INSERT INTO warga
            (nik,nama_lengkap,tempat_lahir,tanggal_lahir,jenis_kelamin,pekerjaan,alamat,no_hp,email,password)
            VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssssssss',
            $old['nik'], $old['nama_lengkap'], $old['tempat_lahir'], $old['tanggal_lahir'],
            $old['jenis_kelamin'], $old['pekerjaan'], $old['alamat'], $old['no_hp'],
            $old['email'], $hash);
        if ($stmt->execute()) {
            $_SESSION['warga_id'] = $stmt->insert_id;
            $_SESSION['warga_nama'] = $old['nama_lengkap'];
            set_flash('success', 'Pendaftaran berhasil. Selamat datang, ' . $old['nama_lengkap'] . '.');
            header('Location: warga/index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}

$halaman_aktif = '';
$judul_halaman = 'Registrasi Warga';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Registrasi Akun Warga</h1>
        <p>Daftar sekali, ajukan surat kapan saja tanpa mengisi ulang data.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card" style="max-width:780px;margin:0 auto;">
            <h2>Formulir Pendaftaran</h2>
            <p class="text-muted">Isi data sesuai KTP. Data ini akan otomatis terpakai saat Anda mengajukan surat.</p>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <strong>Periksa kembali isian Anda:</strong>
                    <ul><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="form-row two">
                    <div>
                        <label>NIK (16 digit) <span class="req">*</span></label>
                        <input type="text" name="nik" maxlength="16" pattern="\d{16}" value="<?= $old['nik'] ?>" required>
                    </div>
                    <div>
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="nama_lengkap" value="<?= $old['nama_lengkap'] ?>" required>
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

                <div class="form-row two">
                    <div>
                        <label>No. HP / WhatsApp <span class="req">*</span></label>
                        <input type="text" name="no_hp" pattern="\d{10,15}" value="<?= $old['no_hp'] ?>" required>
                    </div>
                    <div>
                        <label>Email (opsional)</label>
                        <input type="email" name="email" value="<?= $old['email'] ?>">
                    </div>
                </div>

                <hr class="sep">

                <div class="form-row two">
                    <div>
                        <label>Password <span class="req">*</span></label>
                        <input type="password" name="password" minlength="6" required>
                    </div>
                    <div>
                        <label>Konfirmasi Password <span class="req">*</span></label>
                        <input type="password" name="konfirmasi" minlength="6" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
            </form>

            <div class="auth-foot">
                Sudah punya akun? <a href="login_warga.php">Masuk di sini</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

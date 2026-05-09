<?php
require_once __DIR__ . '/includes/fungsi.php';

if (!empty($_SESSION['warga_id'])) {
    header('Location: warga/index.php');
    exit;
}

$error = '';
$nik_input = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik_input = bersihkan($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $koneksi->prepare("SELECT * FROM warga WHERE nik = ? LIMIT 1");
    $stmt->bind_param('s', $nik_input);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['warga_id'] = $u['id'];
        $_SESSION['warga_nama'] = $u['nama_lengkap'];
        header('Location: warga/index.php');
        exit;
    } else {
        $error = 'NIK atau password salah.';
    }
}

$halaman_aktif = '';
$judul_halaman = 'Login Warga';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Login Akun Warga</h1>
        <p>Masuk untuk mengajukan surat dan melihat riwayat pengajuan Anda.</p>
    </div>
</section>

<section class="section">
    <div class="container auth-wrap">
        <div class="card auth-card">
            <h2>Masuk ke Akun</h2>

            <?php tampilkan_flash(); ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="form-row">
                    <label>NIK (16 digit)</label>
                    <input type="text" name="nik" maxlength="16" pattern="\d{16}" value="<?= $nik_input ?>" required autofocus>
                </div>
                <div class="form-row">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>

            <div class="auth-foot">
                Belum punya akun? <a href="registrasi_warga.php">Daftar di sini</a>
            </div>
        </div>

        <aside class="auth-side">
            <h3>Keuntungan Memiliki Akun</h3>
            <ul class="check-list">
                <li>Tidak perlu mengisi data pribadi berulang</li>
                <li>Riwayat pengajuan tersimpan rapi</li>
                <li>Dapat melampirkan dokumen pendukung (KTP, KK)</li>
                <li>Pantau status pengajuan secara real-time</li>
                <li>Catatan dari petugas langsung tampil di akun</li>
            </ul>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

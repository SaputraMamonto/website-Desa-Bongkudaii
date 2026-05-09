<?php
$menu_warga = 'profil';
$judul_halaman = 'Profil & Password';
require_once __DIR__ . '/_layout_atas.php';

$errors = [];
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_profil'])) {
    $nama = bersihkan($_POST['nama_lengkap']);
    $tempat = bersihkan($_POST['tempat_lahir']);
    $tgl = bersihkan($_POST['tanggal_lahir']);
    $jk = bersihkan($_POST['jenis_kelamin']);
    $kerja = bersihkan($_POST['pekerjaan']);
    $alamat = bersihkan($_POST['alamat']);
    $hp = bersihkan($_POST['no_hp']);
    $email = bersihkan($_POST['email']);

    if (!preg_match('/^\d{10,15}$/', $hp)) $errors[] = 'No. HP harus 10-15 digit.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';

    if (empty($errors)) {
        $stmt = $koneksi->prepare("UPDATE warga SET nama_lengkap=?, tempat_lahir=?, tanggal_lahir=?,
            jenis_kelamin=?, pekerjaan=?, alamat=?, no_hp=?, email=? WHERE id=?");
        $stmt->bind_param('ssssssssi', $nama, $tempat, $tgl, $jk, $kerja, $alamat, $hp, $email, $warga['id']);
        $stmt->execute();
        set_flash('success', 'Profil berhasil diperbarui.');
        header('Location: profil.php'); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_password'])) {
    $lama = $_POST['password_lama'] ?? '';
    $baru = $_POST['password_baru'] ?? '';
    $konf = $_POST['konfirmasi'] ?? '';

    if (!password_verify($lama, $warga['password'])) $errors[] = 'Password lama salah.';
    if (strlen($baru) < 6) $errors[] = 'Password baru minimal 6 karakter.';
    if ($baru !== $konf) $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        $hash = password_hash($baru, PASSWORD_BCRYPT);
        $stmt = $koneksi->prepare("UPDATE warga SET password=? WHERE id=?");
        $stmt->bind_param('si', $hash, $warga['id']);
        $stmt->execute();
        set_flash('success', 'Password berhasil diubah.');
        header('Location: profil.php'); exit;
    }
}
?>

<?php if ($errors): ?>
    <div class="alert alert-danger"><ul><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="admin-grid">
    <div class="card">
        <h2>Data Pribadi</h2>
        <p class="text-muted">Data ini otomatis terpakai saat Anda mengajukan surat.</p>
        <form method="post" class="form-grid">
            <div class="form-row two">
                <div><label>NIK</label><input type="text" value="<?= $warga['nik'] ?>" disabled></div>
                <div><label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="<?= $warga['nama_lengkap'] ?>" required></div>
            </div>
            <div class="form-row two">
                <div><label>Tempat Lahir</label><input type="text" name="tempat_lahir" value="<?= $warga['tempat_lahir'] ?>" required></div>
                <div><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="<?= $warga['tanggal_lahir'] ?>" required></div>
            </div>
            <div class="form-row two">
                <div>
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option <?= $warga['jenis_kelamin']==='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                        <option <?= $warga['jenis_kelamin']==='Perempuan'?'selected':'' ?>>Perempuan</option>
                    </select>
                </div>
                <div><label>Pekerjaan</label><input type="text" name="pekerjaan" value="<?= $warga['pekerjaan'] ?>" required></div>
            </div>
            <div class="form-row">
                <label>Alamat</label>
                <textarea name="alamat" rows="2" required><?= $warga['alamat'] ?></textarea>
            </div>
            <div class="form-row two">
                <div><label>No. HP</label><input type="text" name="no_hp" pattern="\d{10,15}" value="<?= $warga['no_hp'] ?>" required></div>
                <div><label>Email</label><input type="email" name="email" value="<?= $warga['email'] ?>"></div>
            </div>
            <button type="submit" name="simpan_profil" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <div class="card">
        <h2>Ubah Password</h2>
        <form method="post" class="form-grid">
            <div class="form-row">
                <label>Password Lama</label>
                <input type="password" name="password_lama" required>
            </div>
            <div class="form-row">
                <label>Password Baru (min. 6)</label>
                <input type="password" name="password_baru" minlength="6" required>
            </div>
            <div class="form-row">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi" minlength="6" required>
            </div>
            <button type="submit" name="ubah_password" class="btn btn-primary">Ubah Password</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/_layout_bawah.php'; ?>

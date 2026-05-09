<?php
$menu_aktif = 'profil';
$judul_admin = 'Profil Desa';
require_once __DIR__ . '/layout_atas.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $koneksi->prepare("UPDATE profil_desa SET
        nama_desa=?, kecamatan=?, kabupaten=?, provinsi=?, kode_pos=?,
        alamat_kantor=?, telepon=?, email=?, kepala_desa=?,
        sejarah=?, visi=?, misi=?,
        jumlah_penduduk=?, jumlah_kk=?, luas_wilayah=? WHERE id=1");

    $nama = bersihkan($_POST['nama_desa']);
    $kec = bersihkan($_POST['kecamatan']);
    $kab = bersihkan($_POST['kabupaten']);
    $prov = bersihkan($_POST['provinsi']);
    $kp = bersihkan($_POST['kode_pos']);
    $alm = bersihkan($_POST['alamat_kantor']);
    $tlp = bersihkan($_POST['telepon']);
    $eml = bersihkan($_POST['email']);
    $kd = bersihkan($_POST['kepala_desa']);
    $sj = bersihkan($_POST['sejarah']);
    $vs = bersihkan($_POST['visi']);
    $ms = bersihkan($_POST['misi']);
    $jp = (int)$_POST['jumlah_penduduk'];
    $jk = (int)$_POST['jumlah_kk'];
    $lw = bersihkan($_POST['luas_wilayah']);

    $stmt->bind_param('ssssssssssssiis',
        $nama, $kec, $kab, $prov, $kp, $alm, $tlp, $eml, $kd,
        $sj, $vs, $ms, $jp, $jk, $lw);
    $stmt->execute();
    set_flash('success', 'Profil desa berhasil diperbarui.');
    header('Location: profil.php'); exit;
}

$p = ambil_profil();
?>

<div class="card">
    <h2>Edit Profil Desa</h2>
    <p class="text-muted">Data berikut akan tampil di seluruh halaman website.</p>

    <form method="post" class="form-grid">
        <div class="form-row two">
            <div><label>Nama Desa</label><input type="text" name="nama_desa" value="<?= $p['nama_desa'] ?>" required></div>
            <div><label>Kepala Desa</label><input type="text" name="kepala_desa" value="<?= $p['kepala_desa'] ?>" required></div>
        </div>
        <div class="form-row two">
            <div><label>Kecamatan</label><input type="text" name="kecamatan" value="<?= $p['kecamatan'] ?>" required></div>
            <div><label>Kabupaten</label><input type="text" name="kabupaten" value="<?= $p['kabupaten'] ?>" required></div>
        </div>
        <div class="form-row two">
            <div><label>Provinsi</label><input type="text" name="provinsi" value="<?= $p['provinsi'] ?>" required></div>
            <div><label>Kode Pos</label><input type="text" name="kode_pos" value="<?= $p['kode_pos'] ?>" required></div>
        </div>
        <div class="form-row">
            <label>Alamat Kantor</label>
            <input type="text" name="alamat_kantor" value="<?= $p['alamat_kantor'] ?>" required>
        </div>
        <div class="form-row two">
            <div><label>Telepon</label><input type="text" name="telepon" value="<?= $p['telepon'] ?>"></div>
            <div><label>Email</label><input type="email" name="email" value="<?= $p['email'] ?>"></div>
        </div>
        <div class="form-row three">
            <div><label>Jumlah Penduduk</label><input type="number" name="jumlah_penduduk" value="<?= $p['jumlah_penduduk'] ?>"></div>
            <div><label>Jumlah KK</label><input type="number" name="jumlah_kk" value="<?= $p['jumlah_kk'] ?>"></div>
            <div><label>Luas Wilayah</label><input type="text" name="luas_wilayah" value="<?= $p['luas_wilayah'] ?>"></div>
        </div>
        <div class="form-row">
            <label>Sejarah Desa</label>
            <textarea name="sejarah" rows="5"><?= $p['sejarah'] ?></textarea>
        </div>
        <div class="form-row two">
            <div>
                <label>Visi</label>
                <textarea name="visi" rows="4"><?= $p['visi'] ?></textarea>
            </div>
            <div>
                <label>Misi</label>
                <textarea name="misi" rows="4"><?= $p['misi'] ?></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

<?php require_once __DIR__ . '/layout_bawah.php'; ?>

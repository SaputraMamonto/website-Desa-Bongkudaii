<?php
$menu_aktif = 'pengumuman';
$judul_admin = 'Manajemen Pengumuman';
require_once __DIR__ . '/layout_atas.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $judul = bersihkan($_POST['judul']);
    $kategori = bersihkan($_POST['kategori']);
    $tanggal = bersihkan($_POST['tanggal']);
    $isi = bersihkan($_POST['isi']);

    if ($id > 0) {
        $stmt = $koneksi->prepare("UPDATE pengumuman SET judul=?, kategori=?, tanggal=?, isi=? WHERE id=?");
        $stmt->bind_param('ssssi', $judul, $kategori, $tanggal, $isi, $id);
        $stmt->execute();
        set_flash('success', 'Pengumuman diperbarui.');
    } else {
        $stmt = $koneksi->prepare("INSERT INTO pengumuman (judul,kategori,tanggal,isi) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $judul, $kategori, $tanggal, $isi);
        $stmt->execute();
        set_flash('success', 'Pengumuman ditambahkan.');
    }
    header('Location: pengumuman.php'); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $koneksi->prepare("DELETE FROM pengumuman WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    set_flash('success', 'Pengumuman dihapus.');
    header('Location: pengumuman.php'); exit;
}

// Edit mode
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM pengumuman WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$semua = $koneksi->query("SELECT * FROM pengumuman ORDER BY tanggal DESC, id DESC");
?>

<div class="admin-grid">
    <div class="card">
        <div class="card-head">
            <h2><?= $edit ? 'Edit Pengumuman' : 'Tambah Pengumuman' ?></h2>
            <?php if ($edit): ?><a href="pengumuman.php" class="btn btn-sm btn-outline">+ Tambah Baru</a><?php endif; ?>
        </div>
        <form method="post" class="form-grid">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <div class="form-row">
                <label>Judul</label>
                <input type="text" name="judul" value="<?= $edit['judul'] ?? '' ?>" required>
            </div>
            <div class="form-row two">
                <div>
                    <label>Kategori</label>
                    <input type="text" name="kategori" list="kategori-list" value="<?= $edit['kategori'] ?? 'Umum' ?>" required>
                    <datalist id="kategori-list">
                        <option value="Umum"><option value="Kegiatan"><option value="Bantuan">
                        <option value="Kesehatan"><option value="Pemerintahan"><option value="Pendidikan">
                    </datalist>
                </div>
                <div>
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= $edit['tanggal'] ?? date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="form-row">
                <label>Isi Pengumuman</label>
                <textarea name="isi" rows="6" required><?= $edit['isi'] ?? '' ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><?= $edit?'Simpan Perubahan':'Tambah Pengumuman' ?></button>
        </form>
    </div>

    <div class="card">
        <div class="card-head"><h2>Daftar Pengumuman</h2></div>
        <table class="table">
            <thead>
                <tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th></th></tr>
            </thead>
            <tbody>
                <?php if ($semua->num_rows === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada pengumuman.</td></tr>
                <?php else: while ($p = $semua->fetch_assoc()): ?>
                    <tr>
                        <td><?= $p['judul'] ?></td>
                        <td><span class="badge badge-default"><?= $p['kategori'] ?></span></td>
                        <td><?= format_tanggal($p['tanggal']) ?></td>
                        <td class="text-right">
                            <a class="btn btn-sm btn-outline" href="?edit=<?= $p['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus pengumuman ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/layout_bawah.php'; ?>

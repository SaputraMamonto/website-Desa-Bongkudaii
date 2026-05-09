<?php
require_once __DIR__ . '/koneksi.php';

/**
 * Sanitasi input agar aman dari XSS dasar.
 */
function bersihkan($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Mengambil profil desa (selalu satu baris).
 */
function ambil_profil() {
    global $koneksi;
    $hasil = $koneksi->query("SELECT * FROM profil_desa LIMIT 1");
    return $hasil->fetch_assoc();
}

/**
 * Format tanggal Indonesia.
 */
function format_tanggal($tanggal) {
    if (empty($tanggal) || $tanggal === '0000-00-00') return '-';
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $ts = strtotime($tanggal);
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Membuat nomor pengajuan surat unik.
 */
function buat_nomor_pengajuan() {
    global $koneksi;
    $tgl = date('Ymd');
    $hasil = $koneksi->query("SELECT COUNT(*) AS jml FROM pengajuan_surat
                              WHERE DATE(dibuat_pada) = CURDATE()");
    $row = $hasil->fetch_assoc();
    $urut = str_pad($row['jml'] + 1, 3, '0', STR_PAD_LEFT);
    return "SRT-{$tgl}-{$urut}";
}

/**
 * Pemeriksaan login admin.
 */
function wajib_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Pemeriksaan login warga. Selalu redirect ke /login_warga.php di root.
 */
function wajib_login_warga() {
    if (empty($_SESSION['warga_id'])) {
        $_SESSION['flash'] = ['tipe' => 'info', 'pesan' => 'Silakan login terlebih dahulu untuk melanjutkan.'];
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        // Jika sedang di subfolder (mis. /warga/...), naik satu level
        if (basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'warga') {
            $base = rtrim(dirname($base), '/');
        }
        header('Location: ' . $base . '/login_warga.php');
        exit;
    }
}

/**
 * Ambil data warga yang sedang login.
 */
function warga_aktif() {
    global $koneksi;
    if (empty($_SESSION['warga_id'])) return null;
    $stmt = $koneksi->prepare("SELECT * FROM warga WHERE id = ?");
    $stmt->bind_param('i', $_SESSION['warga_id']);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Format ukuran file.
 */
function format_ukuran($bytes) {
    if ($bytes >= 1048576) return number_format($bytes/1048576, 1, ',', '.') . ' MB';
    if ($bytes >= 1024) return number_format($bytes/1024, 0, ',', '.') . ' KB';
    return $bytes . ' B';
}

/**
 * Pesan flash sederhana.
 */
function set_flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilkan_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-' . $f['tipe'] . '">' . $f['pesan'] . '</div>';
        unset($_SESSION['flash']);
    }
}

/**
 * Badge status berwarna.
 */
function badge_status($status) {
    $kelas = [
        'Menunggu'  => 'badge-warning',
        'Diproses'  => 'badge-info',
        'Disetujui' => 'badge-success',
        'Ditolak'   => 'badge-danger',
    ];
    $k = $kelas[$status] ?? 'badge-default';
    return '<span class="badge ' . $k . '">' . $status . '</span>';
}

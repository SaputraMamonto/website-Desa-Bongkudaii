<?php
require_once __DIR__ . '/includes/fungsi.php';
unset($_SESSION['warga_id'], $_SESSION['warga_nama']);
set_flash('success', 'Anda telah keluar dari akun.');
header('Location: index.php');
exit;

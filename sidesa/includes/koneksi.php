<?php
/**
 * Konfigurasi koneksi database
 * Sesuaikan dengan pengaturan server lokal Anda (XAMPP/Laragon umumnya
 * tidak perlu diubah).
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'sidesa';

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die('Koneksi database gagal: ' . $koneksi->connect_error);
}

$koneksi->set_charset('utf8mb4');

date_default_timezone_set('Asia/Makassar');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

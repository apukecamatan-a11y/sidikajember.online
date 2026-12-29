<?php
// cek.php - pemeriksa pemasangan SIDIKA. HAPUS dari server setelah dipakai.
ini_set('display_errors', '0');
header('Content-Type: text/plain; charset=utf-8');
function hasil($ok, $teks) { echo ($ok ? '[OK]    ' : '[GAGAL] ') . $teks . "\n"; }

hasil(version_compare(PHP_VERSION, '7.3', '>='), 'PHP ' . PHP_VERSION . ' (minimal 7.3)');
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
hasil($https, 'Dibuka lewat https:// (wajib, agar login tersimpan)');

// Berkas harus ada dan versi baru
foreach (['index.html' => 'Kata sandi diperiksa di server', 'storage.php' => 'akses.php', 'login.php' => 'akun-bawaan.php',
          'pin-kipi.php' => 'akses.php', 'akses.php' => '@is_dir', 'akun-bawaan.php' => 'sandi',
          'config.php' => 'DB_NAME', 'config.js' => 'STORAGE_API_KEY'] as $f => $tanda) {
  $isi = @file_get_contents(__DIR__ . '/' . $f);
  if ($isi === false) hasil(false, "$f TIDAK ADA di folder ini");
  else hasil(strpos($isi, $tanda) !== false, "$f " . (strpos($isi, $tanda) !== false ? 'versi sesuai' : 'masih VERSI LAMA atau salah berkas'));
}

if (is_file(__DIR__ . '/config.php')) {
  require __DIR__ . '/config.php';
  $js = (string)@file_get_contents(__DIR__ . '/config.js');
  hasil(empty($API_TOKEN) || strpos($js, $API_TOKEN) !== false, 'Token config.js sama dengan config.php');
  try {
    $pdo = new PDO("mysql:host={$DB_HOST};port=" . (int)($DB_PORT ?? 3306) . ";dbname={$DB_NAME};charset=utf8mb4",
      $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    hasil(true, 'Koneksi database');
    $n = $pdo->query('SELECT COUNT(*) FROM app_storage')->fetchColumn();
    hasil($n > 0, "Tabel app_storage berisi $n baris");
    $n = $pdo->query("SELECT COUNT(*) FROM app_storage WHERE storage_key LIKE 'bayi-records:%'")->fetchColumn();
    hasil($n > 0, "Data bayi tersimpan untuk $n Puskesmas");
  } catch (Throwable $e) {
    // Hanya kode galat, tanpa nama user atau kata sandi database.
    hasil(false, 'Database: kode ' . $e->getCode() . ' (1045 = user/password salah, 1049/1044 = nama database salah, 42S02 = tabel tidak ada)');
  }
}

if (is_file(__DIR__ . '/akses.php')) {
  require __DIR__ . '/akses.php';
  set_error_handler(function ($no, $pesan) { if (error_reporting() & $no) echo "        peringatan PHP: $pesan\n"; return true; });
  mulaiSesi();
  $_SESSION['cek'] = 1;
  hasil(session_status() === PHP_SESSION_ACTIVE && session_write_close(), 'Sesi server bisa dibuat dan disimpan');
}
echo "\nSelesai. Hapus cek.php dari server.\n";

<?php
// api/pin-kipi.php - PIN Layanan KIPI. Hanya diberikan kepada akun yang sudah lolos api/login.php.
// RAHASIA: berkas ini berisi PIN 50 Puskesmas. Jangan dibagikan atau diunggah ke tempat publik.
declare(strict_types=1);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function jawab(array $data, int $kode = 200): void {
  http_response_code($kode);
  echo json_encode($data);
  exit;
}

$PIN = [
  'pkm-kencong' => 'xxxxxx',
  'pkm-cakru' => 'xxxxxx',
  'pkm-gumukmas' => 'xxxxxx',
  'pkm-tembokrejo' => 'xxxxxx',
  'pkm-puger' => 'xxxxxx',
  'pkm-kasiyan' => 'xxxxxx',
 
];

session_set_cookie_params(['httponly' => true, 'secure' => true, 'samesite' => 'Strict', 'path' => '/']);
session_start();
$metode = $_SERVER['REQUEST_METHOD'] ?? '';

// POST = keluar: hapus sesi server.
if ($metode === 'POST') {
  $_SESSION = [];
  session_destroy();
  jawab(['ok' => true]);
}
if ($metode !== 'GET') jawab(['error' => 'method_not_allowed'], 405);

$akun = $_SESSION['akun'] ?? null;
if (!is_array($akun)) jawab(['error' => 'belum_login'], 401);

$diminta = is_string($_GET['pkm'] ?? null) ? $_GET['pkm'] : '';
$milik = preg_replace('/^surveilans-/', '', (string)($akun['slug'] ?? ''));
// Akun Dinas boleh melihat semua; akun lain hanya Puskesmasnya sendiri.
if ($milik !== 'sidikajember' && $milik !== $diminta) jawab(['error' => 'bukan_wilayah_anda'], 403);
if (!isset($PIN[$diminta])) jawab(['error' => 'pin_tidak_ada'], 404);
jawab(['pin' => $PIN[$diminta]]);

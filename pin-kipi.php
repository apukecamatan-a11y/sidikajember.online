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
  'pkm-kencong' => '83372148',
  'pkm-cakru' => '20572354',
  'pkm-gumukmas' => '52927561',
  'pkm-tembokrejo' => '65545064',
  'pkm-puger' => '38141160',
  'pkm-kasiyan' => '99705645',
  'pkm-wuluhan' => '56530510',
  'pkm-lojejer' => '70812213',
  'pkm-ambulu' => '53545764',
  'pkm-sabrang' => '89809003',
  'pkm-andongsari' => '40720044',
  'pkm-tempurejo' => '12230711',
  'pkm-curahnongko' => '58420966',
  'pkm-silo-i' => '22200072',
  'pkm-silo-ii' => '70883576',
  'pkm-mayang' => '47893142',
  'pkm-mumbulsari' => '58318905',
  'pkm-jenggawah' => '61051041',
  'pkm-kemuningsari-kidul' => '81632031',
  'pkm-ajung' => '16055084',
  'pkm-rambipuji' => '21717647',
  'pkm-nogosari' => '63201533',
  'pkm-balung' => '80370427',
  'pkm-karangduren' => '87330359',
  'pkm-umbulsari' => '10168090',
  'pkm-paleran' => '14169590',
  'pkm-semboro' => '35829175',
  'pkm-jombang' => '92365860',
  'pkm-sumberbaru' => '34046740',
  'pkm-rowotengah' => '38447904',
  'pkm-tanggul' => '48372979',
  'pkm-klatakan' => '95345141',
  'pkm-bangsalsari' => '20153286',
  'pkm-sukorejo' => '22019240',
  'pkm-panti' => '42066310',
  'pkm-sukorambi' => '56790297',
  'pkm-arjasa' => '87555155',
  'pkm-pakusari' => '75384902',
  'pkm-kalisat' => '92859861',
  'pkm-ledokombo' => '79775850',
  'pkm-sumberjambe' => '44008733',
  'pkm-sukowono' => '21710904',
  'pkm-jelbuk' => '98673220',
  'pkm-kaliwates' => '68740237',
  'pkm-mangli' => '55458782',
  'pkm-jember-kidul' => '64818344',
  'pkm-sumbersari' => '65468650',
  'pkm-gladakpakem' => '31278110',
  'pkm-patrang' => '74757811',
  'pkm-banjarsengon' => '61280836',
];

require __DIR__ . '/akses.php';
mulaiSesi();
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

if (!empty($akun['bawaan'])) jawab(['error' => 'sandi_bawaan'], 403);
$diminta = is_string($_GET['pkm'] ?? null) ? $_GET['pkm'] : '';
$milik = preg_replace('/^surveilans-/', '', (string)($akun['slug'] ?? ''));
// Akun Dinas boleh melihat semua; akun lain hanya Puskesmasnya sendiri.
if ($milik !== 'sidikajember' && $milik !== $diminta) jawab(['error' => 'bukan_wilayah_anda'], 403);
if (!isset($PIN[$diminta])) jawab(['error' => 'pin_tidak_ada'], 404);
jawab(['pin' => $PIN[$diminta]]);

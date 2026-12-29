<?php
// login.php - satu-satunya tempat kata sandi diperiksa untuk masuk aplikasi.
declare(strict_types=1);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require __DIR__ . '/config.php';
require __DIR__ . '/akses.php';
$bawaan = require __DIR__ . '/akun-bawaan.php';

function jawab(array $data, int $kode = 200): void {
  http_response_code($kode);
  echo json_encode($data);
  exit;
}
function cocok(string $isian, string $tersimpan): bool {
  if (password_get_info($tersimpan)['algoName'] !== 'unknown') return password_verify($isian, $tersimpan);
  return $tersimpan !== '' && hash_equals($tersimpan, $isian);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') jawab(['error' => 'method_not_allowed'], 405);
$body = json_decode((string)file_get_contents('php://input'), true);
$user = is_array($body) && is_string($body['username'] ?? null) ? trim($body['username']) : '';
$sandi = is_array($body) && is_string($body['password'] ?? null) ? $body['password'] : '';
if ($user === '' || $sandi === '') jawab(['error' => 'isian_kosong'], 400);

// Maksimal 20 kali gagal per alamat IP dalam 15 menit
$catatan = sys_get_temp_dir() . '/sidika-login-' . hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? ''));
$gagal = is_file($catatan) && time() - filemtime($catatan) < 900 ? (int)file_get_contents($catatan) : 0;
if ($gagal >= 20) jawab(['error' => 'terlalu_banyak_percobaan'], 429);

$at = strrpos($user, '@');
$u = slug($at === false ? $user : substr($user, 0, $at));
$uPkm = $at === false ? '' : slug(substr($user, $at + 1));
$akun = null; $gagalPkm = ''; $gagalUser = ''; $gagalPeran = '';

try {
  $pdo = new PDO("mysql:host={$DB_HOST};port=" . (int)($DB_PORT ?? 3306) . ";dbname={$DB_NAME};charset=utf8mb4",
    $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  $ambil = function (string $key) use ($pdo): ?string {
    $q = $pdo->prepare('SELECT storage_value FROM app_storage WHERE storage_key = ? LIMIT 1');
    $q->execute([$key]);
    $v = $q->fetchColumn();
    return $v === false ? null : (string)$v;
  };
  // Akun admin/surveilans: kata sandi tersimpan, atau kata sandi awal bila belum pernah diganti.
  $periksa = function (string $peran, string $slug, bool $sv, string $pkm, string $nama, string $label)
      use ($ambil, $bawaan, $sandi, &$gagalPkm, &$gagalUser, &$gagalPeran): ?array {
    $kunci = ($sv ? 'surveilans-' : '') . $slug;
    $gagalPkm = $pkm; $gagalUser = $nama; $gagalPeran = $label;
    $awal = $bawaan['sandi'][$kunci] ?? '';
    $simpan = $ambil("account-pwd:$kunci");
    if (!cocok($sandi, ($simpan === null || $simpan === '') ? $awal : $simpan)) return null;
    return ['peran' => $peran, 'slug' => $slug, 'sv' => $sv, 'op' => null, 'pkm' => $pkm,
            'user' => $nama, 'role' => $label, 'bawaan' => $awal !== '' && hash_equals($awal, $sandi)];
  };

  $admin = null; $sv = null;
  foreach ($bawaan['puskesmas'] as $p) {
    $s = slug($p); $pendek = preg_replace('/^pkm-/', '', $s);
    if ($u === $s || $u === "admin-$s") $admin = [$p, $s];
    if ($u === "surveilans-$s" || $u === "surveilans-$pendek") $sv = [$p, $s];
  }

  if ($uPkm === '' && ($u === 'surveilans' || $u === 'surveilans-dinas')) {
    $akun = $periksa('dinas', 'sidikajember', true, '__DINAS__', $u, 'Surveilans Dinas');
  } elseif ($uPkm === '' && $sv) {
    $akun = $periksa('admin', $sv[1], true, $sv[0], $u, 'Surveilans Puskesmas');
  } elseif ($uPkm === '' && $u === 'sidikajember') {
    $akun = $periksa('dinas', 'sidikajember', false, '__DINAS__', 'sidikajember', 'Admin Dinas');
  } elseif ($uPkm === '' && $admin) {
    $akun = $periksa('admin', $admin[1], false, $admin[0], $admin[1], 'Admin Puskesmas');
  } else {
    $valid = [];
    foreach ($bawaan['puskesmas'] as $p) {
      $s = slug($p);
      if ($uPkm !== '' && $s !== $uPkm) continue;
      foreach (daftar($ambil("operator-accounts:$s")) as $o) {
        if (slug((string)($o['name'] ?? '')) !== $u) continue;
        $gagalPkm = $p; $gagalUser = (string)$o['name']; $gagalPeran = 'Operator Posyandu';
        if (cocok($sandi, (string)($o['password'] ?? ''))) {
          $valid[] = ['peran' => 'operator', 'slug' => $s, 'sv' => false, 'op' => $o['id'] ?? null, 'pkm' => $p,
                      'user' => (string)$o['name'], 'role' => 'Operator Posyandu', 'bawaan' => false];
        }
      }
    }
    if (count($valid) > 1) jawab(['error' => 'nama_ganda'], 409);
    $akun = $valid[0] ?? null;
  }

  if (!$akun) {
    file_put_contents($catatan, (string)($gagal + 1), LOCK_EX);
    // Catat gagal masuk untuk menu Monitoring Aktivitas Akun (nama tidak dikenal tidak disimpan).
    try {
      $kunciLog = 'activity-log:' . gmdate('Y-m-d', time() + 7 * 3600);
      $log = daftar($ambil($kunciLog));
      $log[] = ['id' => bin2hex(random_bytes(6)), 't' => gmdate('Y-m-d\TH:i:s\Z'), 'type' => 'login-gagal', 'pkm' => $gagalPkm,
                'user' => $gagalUser !== '' ? $gagalUser : '(username tidak dikenal)', 'role' => $gagalPeran,
                'detail' => $gagalUser !== '' ? 'Kata sandi salah' : 'Username tidak ditemukan', 'dev' => '-', 'ua' => '-'];
      $pdo->prepare('INSERT INTO app_storage (storage_key, storage_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE storage_value = VALUES(storage_value)')
          ->execute([$kunciLog, tulisJson(array_slice($log, -3000))]);
    } catch (Throwable $e) { error_log('[login.php] log: ' . $e->getMessage()); }
    jawab(['error' => 'nama_atau_sandi_salah'], 401);
  }
} catch (Throwable $e) {
  error_log('[login.php] ' . $e->getMessage());
  jawab(['error' => 'server_error'], 500);
}

@unlink($catatan);
mulaiSesi();
session_regenerate_id(true);
$_SESSION['akun'] = $akun;
jawab(['ok' => true] + $akun);

<?php
// akses.php - sesi server dan aturan "siapa boleh membaca/mengubah apa".
// Dipakai oleh login.php, pin-kipi.php, dan storage.php.
declare(strict_types=1);

function slug(string $s): string {
  return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($s))), '-');
}
function awalan(string $s, string $a): bool { return strncmp($s, $a, strlen($a)) === 0; }

function mulaiSesi(): void {
  $dir = sys_get_temp_dir() . '/sidika-sesi-' . hash('sha256', __DIR__);
  // @ penting: storage.php mengubah setiap peringatan PHP menjadi galat 500.
  if (@is_dir($dir) || @mkdir($dir, 0700)) session_save_path($dir);
  ini_set('session.gc_maxlifetime', '28800'); // 8 jam, sama dengan aplikasi
  session_set_cookie_params(['httponly' => true, 'secure' => true, 'samesite' => 'Strict', 'path' => '/']);
  session_start();
}

/** Akun yang sedang masuk, atau null. Kunci sesi langsung dilepas agar request lain tidak antre. */
function akunSesi(): ?array {
  if (!isset($_COOKIE[session_name()])) return null;
  mulaiSesi();
  $a = $_SESSION['akun'] ?? null;
  session_write_close();
  return (is_array($a) && isset($a['peran'], $a['slug'], $a['sv'])) ? $a : null;
}

/** Hak atas satu kunci. $aksi: 'baca' | 'tulis' | 'hapus'. */
function boleh(?array $a, string $key, string $aksi): bool {
  $umum = $key === 'sasaran-desa-target-override' || $key === 'data-basis-generated-at'
       || $key === 'sasaran-last-update' || awalan($key, 'pusdatin-target:');
  // Tanpa login: hanya Rekap Publik (data bayi disamarkan oleh storage.php).
  if ($a === null) return $aksi === 'baca' && ($umum || awalan($key, 'bayi-records:'));

  $s = $a['slug']; $sv = $a['sv']; $dinas = $a['peran'] === 'dinas'; $operator = $a['peran'] === 'operator';
  if ($dinas && !$sv) return true;

  $sendiri = ($sv ? 'surveilans-' : '') . $s;
  $profil = $key === "account-profile:$sendiri" || awalan($key, "account-profile:$sendiri:")
          || ($sv && $key === "account-profile:$s:surveilans");
  $pribadi = $profil || $key === "helpdesk-read:$s" || awalan($key, 'activity-log:')
          || (!$operator && $key === "account-pwd:$sendiri");

  if ($aksi === 'baca') {
    if ($dinas) return true; // Surveilans Dinas: membaca semua
    if ($umum || $pribadi || $key === 'helpdesk-index' || awalan($key, 'helpdesk-file:') || awalan($key, 'data-basis:')) return true;
    if ($sv) return $key === "bayi-records:$s" || $key === "kipi-pantau:$s" || $key === "operator-accounts:$s"; // tanpa kata sandi
    return in_array($key, ["bayi-records:$s", "balita-records:$s", "wus-records:$s", "bumil-records:$s",
        "kipi-pantau:$s", "operator-accounts:$s", "role:$s", "assigned-posy:$s", "assigned-desa:$s"], true)
      || awalan($key, 'mutasi-masuk:') || awalan($key, 'mutasi-keluar:'); // isinya disaring
  }

  if ($sv) {
    $kipi = $dinas ? awalan($key, 'kipi-pantau:') : $key === "kipi-pantau:$s";
    return $kipi || ($aksi === 'tulis' && ($pribadi || $key === 'sasaran-last-update'));
  }
  if ($aksi === 'hapus') return !$operator && in_array($key, ["bayi-records:$s", "balita-records:$s", "wus-records:$s", "bumil-records:$s"], true);
  if ($pribadi || $key === 'sasaran-last-update') return true;
  if (in_array($key, ["bayi-records:$s", "balita-records:$s", "wus-records:$s", "bumil-records:$s",
      "kipi-pantau:$s", "operator-accounts:$s", "role:$s", "assigned-posy:$s", "assigned-desa:$s"], true)) return true;
  if (!$operator && $key === "pusdatin-target:$s") return true;
  return awalan($key, 'mutasi-masuk:') || awalan($key, 'mutasi-keluar:'); // isinya digabung
}

function daftar(?string $v): array { $d = json_decode($v ?? '', true); return is_array($d) ? $d : []; }
function tulisJson(array $d): string { return (string)json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }

function milikLog($e, string $s): bool {
  $p = is_array($e) ? (string)($e['pkm'] ?? '') : '';
  return ($p === '__DINAS__' ? 'sidikajember' : slug($p)) === $s;
}
/** Pengajuan mutasi antara Puskesmas sendiri ($s) dan pemilik kotak ($kotak). */
function milikMutasi($e, string $s, string $kotak): bool {
  if (!is_array($e)) return false;
  $p = [(string)($e['from']['slug'] ?? ''), (string)($e['to']['slug'] ?? '')];
  return in_array($s, $p, true) && in_array($kotak, $p, true);
}

/** Saring isi yang dibaca. */
function saringBaca(?array $a, string $key, string $value, string $rahasia): string {
  if ($a === null) return awalan($key, 'bayi-records:') ? samarkan($value, $rahasia) : $value;
  $s = $a['slug'];
  if ($a['peran'] === 'dinas') return $value;
  if (awalan($key, 'activity-log:')) {
    return tulisJson(array_values(array_filter(daftar($value), function ($e) use ($s) { return milikLog($e, $s); })));
  }
  if (preg_match('/^mutasi-(masuk|keluar):(.+)$/', $key, $m) && $m[2] !== $s) {
    return tulisJson(array_values(array_filter(daftar($value), function ($e) use ($s, $m) { return milikMutasi($e, $s, $m[2]); })));
  }
  if (($a['peran'] === 'operator' || $a['sv']) && $key === "operator-accounts:$s") {
    return tulisJson(array_map(function ($o) use ($a) {
      if (($o['id'] ?? '') !== $a['op']) unset($o['password']);
      return $o;
    }, daftar($value)));
  }
  return $value;
}

/** Gabungkan isi yang ditulis dengan data lama, supaya bagian milik orang lain tidak bisa ditimpa. */
function saringTulis(?array $a, string $key, string $value, ?string $lama): string {
  $s = $a['slug'];
  if (awalan($key, 'activity-log:') && ($a['peran'] !== 'dinas' || $a['sv'])) {
    $hasil = daftar($lama); $ada = array_column($hasil, 'id');
    foreach (daftar($value) as $e) if (milikLog($e, $s) && !in_array($e['id'] ?? null, $ada, true)) $hasil[] = $e;
    return tulisJson(array_slice($hasil, -3000));
  }
  if ($a['peran'] === 'dinas') return $value;
  if (preg_match('/^mutasi-(masuk|keluar):(.+)$/', $key, $m) && $m[2] !== $s) {
    $lain = array_filter(daftar($lama), function ($e) use ($s, $m) { return !milikMutasi($e, $s, $m[2]); });
    $baru = array_filter(daftar($value), function ($e) use ($s, $m) { return milikMutasi($e, $s, $m[2]); });
    return tulisJson(array_merge(array_values($lain), array_values($baru)));
  }
  if ($a['peran'] === 'operator' && $key === "operator-accounts:$s") {
    $baru = array_column(daftar($value), 'password', 'id');
    return tulisJson(array_map(function ($o) use ($a, $baru) {
      if (($o['id'] ?? '') === $a['op'] && isset($baru[$a['op']])) $o['password'] = $baru[$a['op']];
      return $o;
    }, daftar($lama)));
  }
  return $value;
}

/** Rekap Publik: buang identitas (nama, NIK, orang tua, alamat, catatan KIPI). */
function samarkan(string $value, string $rahasia): string {
  $simpan = ['id','no','posy','desa','kecamatan','jk','tgl_lahir','ket_tgl',
    'hb0','bcg','polio1','polio2','polio3','polio4','dpt1','dpt2','dpt3','dpt4','pcv1','pcv2','pcv3',
    'rv1','rv2','rv3','ipv1','ipv2','mr1','mr2'];
  $hasil = [];
  foreach (daftar($value) as $r) {
    if (!is_array($r)) continue;
    $x = array_intersect_key($r, array_flip($simpan));
    $ket = strtolower((string)($r['ket'] ?? ''));
    $x['ket'] = strpos($ket, 'meninggal') !== false ? 'Meninggal' : (strpos($ket, 'pindah') !== false ? 'Pindah' : '');
    foreach (['nama', 'ibu'] as $f) {
      $v = slug((string)($r[$f] ?? ''));
      $x[$f] = $v === '' ? '' : 'x' . substr(hash_hmac('sha256', $v, $rahasia), 0, 10);
    }
    if (!empty($r['mutasi_ke']['pkm'])) $x['mutasi_ke'] = ['pkm' => $r['mutasi_ke']['pkm']];
    $hasil[] = $x;
  }
  return tulisJson($hasil);
}

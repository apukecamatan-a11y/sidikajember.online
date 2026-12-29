/*
 * menu.js — navigasi menu/perpindahan halaman yang cepat (SIDIKA Jember)
 *
 * Dipakai oleh useNavLoader() di aplikasi, baik untuk akun Puskesmas (AppInner)
 * maupun akun Dinas (setDinasTab). Cara kerja:
 *  1. Klik menu -> spinner langsung muncul (update mendesak, ringan).
 *  2. Pergantian halaman berat dirender sebagai "transition" React 18: browser
 *     tidak membeku, tampilan lama tetap responsif sampai halaman baru siap.
 *     Tanpa setTimeout 40ms dan tanpa render ganda seperti sebelumnya.
 *  3. Klik beruntun pada menu: hanya menu terakhir yang dirender (yang lama dibatalkan).
 *  4. Scroll konten kembali ke atas otomatis setelah pindah halaman.
 */
(function () {
  "use strict";

  function scrollTop() {
    try {
      var el = document.querySelector(".main") || document.querySelector("main");
      if (el && el.scrollTo) el.scrollTo(0, 0);
      window.scrollTo(0, 0);
    } catch (e) { /* abaikan */ }
  }

  // Hook: const [pendingId, go] = useFastNav(setView)
  window.useFastNav = function useFastNav(setter) {
    var R = window.React;
    var tr = R.useTransition();
    var isPending = tr[0], startTransition = tr[1];
    var st = R.useState(null);
    var target = st[0], setTarget = st[1];
    var last = R.useRef(null);

    var go = R.useCallback(function (id) {
      if (id === last.current) return;      // abaikan klik ulang pada menu yang sama
      last.current = id;
      setTarget(id);                        // spinner tampil seketika
      startTransition(function () {
        setter(id);                         // render halaman berat di latar
        last.current = null;
      });
    }, [setter, startTransition]);

    // setelah transition selesai (isPending=false) spinner hilang & scroll ke atas
    R.useEffect(function () {
      if (!isPending && target !== null) { setTarget(null); scrollTop(); }
    }, [isPending, target]);

    return [isPending ? target : null, go];
  };

  // Peringatan dini bila koneksi lambat: muat ulang skrip CDN penting di latar (preconnect).
  try {
    ["https://cdnjs.cloudflare.com"].forEach(function (h) {
      var l = document.createElement("link");
      l.rel = "preconnect"; l.href = h; l.crossOrigin = "anonymous";
      document.head.appendChild(l);
    });
  } catch (e) { /* abaikan */ }
})();

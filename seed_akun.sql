-- Seed akun awal Admin Dinas + 50 Puskesmas ke tabel app_storage
-- Jalankan di phpMyAdmin (tab SQL). Aman diulang: memakai ON DUPLICATE KEY UPDATE.
-- SUSUNAN USERNAME TERBARU (login tanpa memilih Puskesmas; huruf besar/kecil username diabaikan):
--   * Admin Dinas      : username 'sidikajember'  | kata sandi awal 'dinas2026'
--   * Admin Puskesmas  : username = kode akun Puskesmas (slug nama huruf kecil, spasi -> '-'),
--                        mis. 'PKM Silo I' -> 'pkm-silo-i' (boleh juga 'admin-pkm-silo-i')
--   * Operator Posyandu: tidak di-seed; didaftarkan Admin Puskesmas dari aplikasi
--                        (key 'operator-accounts:<slug>'; username = nama operator, atau nama@kode-puskesmas)
-- Kunci akun Dinas = 'sidikajember' (sesuai accountSlug() di index.html). Kata sandi disimpan teks biasa
-- (account-pwd), sesuai catatan schema.sql. Segera ganti kata sandi dari menu "Ubah Kata Sandi" setelah login.
START TRANSACTION;
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:sidikajember', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:sidikajember', 'dinas2026') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-kencong', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-kencong', 'Kencong2001') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-cakru', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-cakru', 'Cakru2002') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-gumukmas', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-gumukmas', 'Gumukmas2003') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-tembokrejo', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-tembokrejo', 'Tembokrejo2004') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-puger', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-puger', 'Puger2005') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-kasiyan', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-kasiyan', 'Kasiyan2006') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-wuluhan', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-wuluhan', 'Wuluhan2007') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-lojejer', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-lojejer', 'Lojejer2008') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-ambulu', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-ambulu', 'Ambulu2009') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sabrang', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sabrang', 'Sabrang2010') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-andongsari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-andongsari', 'Andongsari2011') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-tempurejo', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-tempurejo', 'Tempurejo2012') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-curahnongko', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-curahnongko', 'Curahnongko2013') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-silo-i', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-silo-i', 'SiloI2014') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-silo-ii', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-silo-ii', 'SiloII2015') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-mayang', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-mayang', 'Mayang2016') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-mumbulsari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-mumbulsari', 'Mumbulsari2017') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-jenggawah', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-jenggawah', 'Jenggawah2018') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-kemuningsari-kidul', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-kemuningsari-kidul', 'KemuningsariKidul2019') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-ajung', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-ajung', 'Ajung2020') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-rambipuji', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-rambipuji', 'Rambipuji2021') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-nogosari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-nogosari', 'Nogosari2022') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-balung', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-balung', 'Balung2023') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-karangduren', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-karangduren', 'Karangduren2024') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-umbulsari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-umbulsari', 'Umbulsari2025') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-paleran', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-paleran', 'Paleran2026') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-semboro', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-semboro', 'Semboro2027') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-jombang', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-jombang', 'Jombang2028') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sumberbaru', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sumberbaru', 'Sumberbaru2029') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-rowotengah', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-rowotengah', 'Rowotengah2030') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-tanggul', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-tanggul', 'Tanggul2031') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-klatakan', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-klatakan', 'Klatakan2032') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-bangsalsari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-bangsalsari', 'Bangsalsari2033') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sukorejo', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sukorejo', 'Sukorejo2034') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-panti', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-panti', 'Panti2035') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sukorambi', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sukorambi', 'Sukorambi2036') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-arjasa', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-arjasa', 'Arjasa2037') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-pakusari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-pakusari', 'Pakusari2038') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-kalisat', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-kalisat', 'Kalisat2039') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-ledokombo', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-ledokombo', 'Ledokombo2040') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sumberjambe', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sumberjambe', 'Sumberjambe2041') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sukowono', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sukowono', 'Sukowono2042') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-jelbuk', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-jelbuk', 'Jelbuk2043') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-kaliwates', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-kaliwates', 'Kaliwates2044') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-mangli', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-mangli', 'Mangli2045') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-jember-kidul', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-jember-kidul', 'JemberKidul2046') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-sumbersari', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-sumbersari', 'Sumbersari2047') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-gladakpakem', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-gladakpakem', 'Gladakpakem2048') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-patrang', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-patrang', 'Patrang2049') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('role:pkm-banjarsengon', 'admin') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
INSERT INTO app_storage (storage_key, storage_value) VALUES ('account-pwd:pkm-banjarsengon', 'Banjarsengon2050') ON DUPLICATE KEY UPDATE storage_value=VALUES(storage_value);
-- OPSIONAL: hapus sisa akun Dinas lama ('admindinas'). Hapus tanda '--' di dua baris di bawah bila ingin dibersihkan.
-- DELETE FROM app_storage WHERE storage_key IN ('role:admindinas', 'account-pwd:admindinas');
COMMIT;

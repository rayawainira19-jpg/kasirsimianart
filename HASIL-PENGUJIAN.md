# Hasil Pengujian — Sistem Kasir Simian Art

Tanggal pengujian: 5 Desember 2026. Lingkungan: PHP 8.5.8 (CLI statis), Laravel 13.45,
SQLite `:memory:` untuk test, SQLite berkas untuk uji asap.

## 1. `php artisan test` — HASIL: 42 PASSED, 0 FAILED (121 assertions)

```
PASS  Tests\Unit\ExampleTest
PASS  Tests\Feature\ExampleTest
PASS  Tests\Feature\AuthentikasiTest      (8 test)
PASS  Tests\Feature\OtorisasiTest         (7 test)
PASS  Tests\Feature\PesananPerhitunganTest (10 test)
PASS  Tests\Feature\PembayaranAturanTest  (9 test)
PASS  Tests\Feature\LaporanTagihanTest    (6 test)
Tests: 42 passed (121 assertions), Duration: 2.20s
```

Perbaikan yang dilakukan selama siklus pengujian (jujur, sebelum lulus): parsing Carbon untuk
waktu pesan/ambil; trait otorisasi pada base Controller (Laravel 13); pola `HasMiddleware` untuk
controller Owner; import model di PembayaranController; view pagination custom (Laravel 13 tidak
lagi menyediakan `simple-default`); normalisasi dua desimal pada `totalPembayaran()`; tiga bug pada
helper test (pelanggan tanpa flag terpercaya/telepon, gaya assertion rate limit).

## 2. Uji asap HTTP (server `artisan serve` + curl) — HASIL: SEMUA LULUS

| Langkah | Hasil |
|---------|-------|
| Halaman login tampil + token CSRF | 200, OK |
| Login Owner (`owner`) | 302 → dashboard, sesi terbentuk |
| Dashboard Owner | 200; judul "Dashboard Owner" + angka format Rp tampil |
| GET /pesanan, /tagihan, /pelanggan, /laporan, /layanan, /pengguna, /promo, /pengaturan, /pesanan/baru, /pelanggan/baru (Owner) | seluruhnya 200 |
| Login Admin (`admin`) | 302 OK |
| Admin GET /layanan | **403** (proteksi peran bekerja di URL, bukan hanya tombol) |
| Admin GET /dashboard | 200 |

## 3. Pemetaan 25 item QA master prompt

| No | Item | Hasil | Bukti (test) |
|----|------|-------|--------------|
| 1 | Login Owner | PASS | AuthentikasiTest::owner_dapat_login |
| 2 | Login Admin | PASS | AuthentikasiTest::admin_dapat_login |
| 3 | Sandi salah ditolak | PASS | kata_sandi_salah_ditolak |
| 4 | Akun nonaktif gagal login | PASS | akun_nonaktif_tidak_dapat_login |
| 5 | Admin tak buka pengaturan Owner | PASS | admin_ditolak_dari_halaman_owner (403) |
| 6 | Admin tak ubah harga | PASS | admin_ditolak_mengubah_harga_layanan |
| 7 | Owner buat akun Admin | PASS | owner_dapat_membuat_akun_admin |
| 8 | Owner kelola layanan | PASS | owner_dapat_mengubah_harga_layanan |
| 9 | Admin buat pelanggan | PASS | admin_dapat_membuat_pelanggan_lewat_form |
| 10 | Admin buat pesanan | PASS | pelanggan_baru_dapat_dibuat_dari_form_pesanan (POST /pesanan) |
| 11 | Kode pesanan tak duplikat | PASS | kode_pesanan_unik_dan_berformat (unik + regex format) |
| 12 | Rincian tersimpan benar | PASS | rincian_tersimpan_dengan_snapshot_harga |
| 13 | Perhitungan per_m2 benar | PASS | perhitungan_per_m2_benar (6 m² × 2 × 100.000 + 50.000 = 1.250.000) |
| 14 | Perhitungan tetap benar | PASS | perhitungan_tetap_benar (2 × 55.000 + 5.000 = 115.000) |
| 15 | DP < 50% ditolak (pelanggan baru) | PASS | dp_kurang_dari_50_persen_ditolak |
| 16 | DP 50% diterima | PASS | dp_50_persen_diterima |
| 17 | Pembayaran ≤ sisa tagihan | PASS | pembayaran_tidak_boleh_melebihi_sisa_tagihan; pesanan_sudah_lunas_tidak_bisa_dibayar_lagi |
| 18 | Pencatat tercatat benar | PASS | pembayaran_tercatat_dengan_admin_yang_benar |
| 19 | Status bayar terupdate | PASS | dp_50_persen_diterima (dp), pesanan_batal_... (belum) |
| 20 | Status pengerjaan terupdate | PASS | status_pengerjaan_dapat_diperbarui; tidak valid ditolak |
| 21 | Invoice sesuai database | PASS | invoice_menampilkan_data_dari_database (nomor, pelanggan, total, bayar, sisa) |
| 22 | Tagihan tampil benar | PASS | tagihan_hanya_menampilkan_sisa_lebih_dari_nol |
| 23 | Pelunasan → lunas | PASS | pelunasan_mengubah_status_menjadi_lunas |
| 24 | Laporan = pembayaran | PASS | laporan_harian_pemasukan_dihitung_dari_pembayaran (Rp 200.000, bukan nilai pesanan 600.000) |
| 25 | Tampilan responsif | SEBAGIAN | CSS responsif dengan breakpoint 1024/768/480px (sidebar jadi menu samping di HP). **Belum diverifikasi perangkat nyata** — uji manual di HP/tablet disarankan; tanpa browser di sandbox pengujian |

## 4. Pengujian manual yang disarankan sebelum go-live

1. Buka di HP nyata (layout sidebar, form pesanan, cetak invoice).
2. Cetak invoice ke printer fisik untuk cek ukuran kertas.
3. Isi kategori & harga layanan final bersama Owner, hapus/tampilkan layanan.
4. Ganti kata sandi seeder; jalankan pada MySQL produksi (`php artisan migrate --force`).
5. Uji alur nyata: pesanan baliho → DP 50% → ubah status cetak → siap → pelunasan → lunas → invoice cetak.

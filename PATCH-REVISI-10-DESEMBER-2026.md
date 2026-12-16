# Patch Revisi Simian Art Digital Printing

## 1. Batu Nisan
- Ukuran 20 x 30 cm: Rp400.000 per unit.
- Ukuran 30 x 40 cm: Rp600.000 per unit.
- Ukuran 40 x 60 cm: Rp900.000 per unit.
- Custom: kasir mengisi panjang, lebar, dan harga manual.
- Harga aktual disimpan pada snapshot `rincian_pesanan.harga_satuan`; ukuran disimpan pada `panjang_m`, `lebar_m`, dan `keterangan`.

## 2. Laporan Excel
- Sistem mempertahankan empat periode laporan: harian, mingguan, bulanan, dan tahunan.\n- Owner dapat mengunduh laporan harian, mingguan, dan bulanan melalui tombol **Unduh Excel Periode Ini**.\n- Laporan tahunan tetap memiliki ekspor Excel tersendiri melalui tombol **Unduh Rekap Excel**.
- File Excel berisi sheet Ringkasan, Rincian Pesanan, dan Rincian Pembayaran.
- Laporan harian/mingguan/bulanan dapat dilihat oleh Owner dan Admin. Laporan tahunan tetap khusus Owner. Keempat pilihan periode tersedia pada pemilih jenis laporan.
- Nilai pesanan dikelompokkan berdasarkan `waktu_pesan`, sedangkan uang masuk dikelompokkan berdasarkan `waktu_bayar`.

## Penerapan
Salin folder dan file di dalam ZIP patch ke root proyek Laravel yang sudah ada, lalu izinkan sistem menimpa file yang sama. Tidak ada migration baru pada patch ini.

## Pemeriksaan
Pemeriksaan sintaks PHP dan JavaScript berhasil. PHPUnit belum dapat dijalankan pada lingkungan pembuat patch karena ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` tidak tersedia. Jalankan `php artisan test` di lingkungan proyek yang memiliki ekstensi tersebut sebelum digunakan operasional.

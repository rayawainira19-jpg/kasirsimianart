# Catatan Perubahan — Stabilisasi Tampilan Laptop & HP

Tanggal: 2026-12-09

## Masalah yang ditemukan

1. Tabel pada halaman **Invoice cetak** (`resources/views/invoice/print.blade.php`) tidak dibungkus
   `.tabel-wadah`, sehingga di layar HP tabel melebar melebihi layar dan membuat seluruh halaman
   bergeser horizontal.
2. Aturan mobile `.tabel { min-width: 560px }` berlaku untuk **semua** tabel, termasuk tabel di luar
   wadah scroll — sumber utama halaman melebar di HP.
3. Grid `.baris` dan kartu belum memiliki `min-width: 0`, sehingga konten panjang (nama pelanggan,
   nominal rupiah) bisa mendorong layout melar di kedua jenis layar.
4. Nominal KPI yang panjang dapat meluber keluar kolom di HP.
5. Saat mencetak invoice, `overflow-x: auto` pada wadah tabel berisiko memotong kolom kanan.

## Perubahan yang dilakukan

### `public/css/app.css`
- `.tabel-wadah` → ditambah `max-width: 100%` dan `-webkit-overflow-scrolling: touch`.
- `.tabel` → ditambah `max-width: 100%`; `min-width: 560px` kini hanya berlaku pada
  `.tabel-wadah .tabel` (tabel di dalam wadah scroll), bukan semua tabel.
- `.baris > * { min-width: 0 }` — anak grid tidak lagi bisa memaksa layout melar.
- `.kpi-nilai` → `overflow-wrap: anywhere` untuk nominal panjang.
- `.kartu, .kpi, .utama, .sidenav { min-width: 0 }` dan `body { overflow-x: clip }` sebagai penjaga
  layout; `img/video/canvas/svg` dibatasi `max-width: 100%`.
- Breakpoint 480px: padding halaman invoice & kertas invoice dirapatkan, judul h1 sedikit diperkecil.
- `@media print`: wadah tabel dipaksa `overflow: visible`, `min-width` tabel dihapus, layout kop
  invoice kembali 2 kolom saat dicetak.

### `resources/views/invoice/print.blade.php`
- Kedua tabel (rincian layanan dan riwayat pembayaran) kini dibungkus `.tabel-wadah`.

### Cache-busting CSS (semua halaman)
- `resources/views/layouts/app.blade.php`, `resources/views/auth/login.blade.php`,
  `resources/views/invoice/print.blade.php`, `resources/views/pesanan/create.blade.php`:
  link `css/app.css` dibubuhkan `?v={waktu-modifikasi-file}` sehingga browser otomatis memuat
  CSS terbaru begitu file ditimpa, tanpa perlu clear cache manual.

### Fitur baru: rekap transaksi Excel (khusus Owner)
- `app/Support/TulisXlsx.php` (BARU): penulis berkas .xlsx multi-sheet mandiri menggunakan
  ZipArchive bawaan PHP — tanpa dependensi composer baru. Gaya sel: judul, kepala tabel navy,
  angka format ribuan, baris total latar kuning; baris kepala dibekukan (frozen).
- `app/Http/Controllers/LaporanController.php`: method `excel()` + helper `rekapBulan()` /
  `rekapTahun()`. Satu berkas = sheet "Ringkasan {tahun}" (per bulan: jumlah pesanan, nilai
  pesanan non-batal, uang masuk, sisa tagihan, jumlah batal + baris TOTAL) + 12 sheet bulan
  ("Januari {tahun}" … "Desember {tahun}"), masing-masing berisi daftar pembayaran (uang masuk)
  dan daftar pesanan lengkap (total, dibayar, sisa, status, pencatat) dengan total per bulan.
- `routes/web.php`: `GET /laporan/excel` (nama route `laporan.excel`) di dalam grup
  `peran:owner` — admin yang mencoba langsung mendapat 403.
- `resources/views/laporan/tahunan.blade.php`: tombol "Unduh Rekap Excel {tahun}" di bar filter.
- Diuji end-to-end: login owner → unduh → dibuka dengan openpyxl (13 sheet, angka ringkasan
  cocok dengan data uji); admin → 403. Database uji dibersihkan kembali setelah pengujian.

## Verifikasi
Halaman uji statis dengan markup identik (sidebar, topbar, KPI, tabel, form, invoice) dirender di
viewport 1280px (laptop), 375px (HP), dan 320px (HP kecil): tidak ada overflow horizontal
(`scrollWidth == clientWidth` pada ketiganya), tabel scroll di dalam kartu, KPI 2 kolom stabil.
Aplikasi PHP sendiri tidak bisa dijalankan di lingkungan pengujian (PHP tidak tersedia), sehingga
pengujian dilakukan pada replika markup statis dengan CSS proyek yang sama.

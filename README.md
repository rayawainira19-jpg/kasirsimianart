# Sistem Kasir Simian Art Digital Printing — Paket H7

Paket ini merupakan penyempurnaan dari proyek Simian Art yang MOE unggah. Fitur kasir, pesanan, pembayaran, pelanggan, invoice, laporan, layanan, promo, dan pengaturan yang sudah ada tetap dipertahankan.

## Kesesuaian Deliverable H7

- **Setup Laravel:** struktur Laravel 13 dipertahankan; konfigurasi Composer dan Vite tersedia.
- **`.env.example`:** disediakan tanpa kredensial lokal.
- **Layout Blade:** `resources/views/layouts/app.blade.php` menjadi layout internal dengan utility Tailwind CSS v4.
- **Komponen reusable:** `x-icon` yang sudah ada serta tambahan `x-alert` dan `x-button`.
- **Beranda dan profil UMKM:** halaman publik `/` dan `/profil` menggunakan `BerandaController`.
- **Autentikasi dan role:** login internal tetap memakai autentikasi Laravel dan middleware `peran`.
- **Proteksi admin:** modul pengelolaan sensitif tetap dilindungi middleware dan Policy di server.

### Catatan pemetaan role

Aplikasi sumber memiliki dua role internal: `owner` dan `admin`. Agar fitur dan data lama tidak rusak, nilai database tersebut **tidak diubah**. Pada tampilan H7, `owner` ditampilkan sebagai **Admin (pengelola sistem)** dan `admin` ditampilkan sebagai **Staff (operator kasir)**. Middleware `peran:owner` tetap menjadi proteksi area admin. Ini adalah pemetaan label, bukan perubahan nilai role pada database.

## Persyaratan

- PHP sesuai `composer.json` (Laravel 13).
- Composer.
- Node.js dan npm.
- Ekstensi PHP yang dibutuhkan Laravel dan SQLite atau MySQL.

## Instalasi di Laragon (Windows)

1. Ekstrak folder proyek ke `D:\laragon\www\simian-kasir`.
2. Buka Terminal/CMD pada folder proyek.
3. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

4. Buat file SQLite kosong `database/database.sqlite` (atau gunakan database MySQL pada `.env`).
5. Jalankan migrasi dan data awal:

```bash
php artisan migrate --seed
```

6. Pasang dan build aset Tailwind:

```bash
npm install
npm run build
```

7. Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

> Jika memakai MySQL, buat database terlebih dahulu lalu isi `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

## Akun awal untuk pengujian

| Label tampilan | Username | Password awal |
|---|---|---|
| Admin (pengelola sistem) | `owner` | `simianowner123` |
| Staff (operator kasir) | `admin` | `simianadmin123` |

Ganti password awal sebelum aplikasi dipakai pada operasional nyata. Jangan unggah `.env`, database lokal, token, atau password ke GitHub.

## Alur GitHub wajib: branch fitur → Pull Request

Jangan mengerjakan atau push langsung ke `main`. Setelah repository kelompok dikloning:

```bash
git checkout main
git pull origin main
git checkout -b feature/h7-laravel-setup
git add .
git commit -m "feat: setup Laravel H7 Simian Art"
git push -u origin feature/h7-laravel-setup
```

Lalu buka GitHub → **Compare & pull request**. Targetkan `main`, isi ringkasan perubahan, minta anggota lain melakukan review, tanggapi komentar, lalu merge setelah disetujui.

### Bukti minimal setiap anggota

Setiap anggota kelompok harus memiliki minimal satu PR yang:
1. dibuat dari branch fitur masing-masing;
2. memiliki perubahan yang jelas;
3. di-review oleh anggota lain (bukan hanya self-approval);
4. memiliki status review/merge yang terlihat di GitHub.

Contoh pembagian:
- Backend: routing, controller, autentikasi, middleware.
- Frontend/UI-UX: layout, komponen Blade, beranda, profil.
- QA/anggota lain: uji login, akses role, tampilan mobile, dan catatan hasil pengujian.

## H8 — Database, Migration, Eloquent, dan Seeder

Struktur H8 mengikuti ERD dan kebutuhan operasional **Simian Art Digital Printing** pada proyek ini. Contoh tabel `menus` dan `daily_orders` pada lembar tugas Warung Tegal tidak disalin mentah-mentah karena domain usaha berbeda. Padanan entitas yang digunakan adalah:

| Contoh template H8 | Entitas proyek Simian Art | Keterangan |
|---|---|---|
| `users` | `pengguna` | Akun Owner/Admin (label UI: Admin/Staff) |
| `menus` | `layanan` | Katalog Baliho, Stiker/Decal, Nisan, Stempel, dan layanan lain |
| `daily_orders` | `pesanan` | Transaksi pesanan; tanggal tersimpan pada `waktu_pesan`, total pada `total` |
| — | `pelanggan` | Data pelanggan yang terkait ke pesanan |
| — | `rincian_pesanan` | Item layanan pada setiap pesanan |
| — | `pembayaran` | Pembayaran pesanan |
| — | `promo`, `pengaturan`, `pengeluaran` | Data pendukung operasional |

### Urutan migration dan relasi

Migration induk dibuat sebelum tabel yang memiliki foreign key: `pengguna`, `pelanggan`, dan `layanan` dibuat sebelum `pesanan`; `pesanan` dibuat sebelum `rincian_pesanan` dan `pembayaran`. Tabel `promo` dan `pengeluaran` dibuat setelah `pengguna`. Semua model domain menggunakan `$fillable`, casts yang sesuai, serta relasi Eloquent `belongsTo` / `hasMany` sesuai foreign key.

### Data seeder

`DatabaseSeeder` menyiapkan 2 akun uji dan 11 jenis layanan berdasarkan katalog yang sudah tercantum di proyek Simian Art. Layanan yang belum memiliki harga operasional ditandai tidak aktif dengan harga `0`; angka tersebut bukan klaim harga jual dan harus dikonfirmasi Owner sebelum diaktifkan. Seeder memakai `updateOrCreate` agar aman dijalankan ulang. Tidak dibuat transaksi atau pelanggan fiktif karena tidak ada data transaksi nyata yang diberikan.

Akun pengujian:

| Peran database | Username | Password awal | Label H7 |
|---|---|---|---|
| `owner` | `owner` | `simianowner123` | Admin |
| `admin` | `admin` | `simianadmin123` | Staff |

Jalankan verifikasi H8 dari root proyek:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan migrate:status
```

**Peringatan:** `migrate:fresh` menghapus seluruh tabel pada database yang sedang dipilih, jadi gunakan database lokal/pengujian dan cadangkan data penting terlebih dahulu.

## Pengujian

Jalankan:

```bash
php artisan test
php artisan route:list
```

Checklist uji manual:
- [ ] `/` menampilkan beranda publik.
- [ ] `/profil` menampilkan profil usaha.
- [ ] `/login` menampilkan form login.
- [ ] login berhasil mengarahkan pengguna ke dashboard.
- [ ] pengguna staff ditolak jika membuka URL admin secara langsung (HTTP 403).
- [ ] admin dapat membuka area pengelolaan.
- [ ] layout dapat digunakan di layar HP dan desktop.

**Catatan:** perubahan H7 sudah disiapkan pada source code, tetapi pengujian Laravel perlu dijalankan kembali di komputer MOE setelah `composer install` dan `npm install`. Jangan menganggap tes lulus sebelum perintah tes benar-benar dijalankan.

# H8 — Database Migration, Eloquent, Relasi & Seeder

## Penyesuaian domain
Template tugas memberi contoh Warung Tegal (`users`, `menus`, `daily_orders`). Repository ini adalah aplikasi **Simian Art Digital Printing**, sehingga struktur tabel mengikuti ERD percetakan yang sudah digunakan agar fitur kasir dan histori pesanan tidak rusak.

| Template Warung Tegal | Simian Art |
|---|---|
| `users` | `pengguna` |
| `menus` | `layanan` |
| `daily_orders` | `pesanan` |

Tabel pendukung: `pelanggan`, `rincian_pesanan`, `pembayaran`, `promo`, `pengaturan`, dan `pengeluaran`.

## Urutan migration
1. `pengguna`, `pelanggan`, `layanan` (tabel induk)
2. `pesanan` (FK ke pelanggan dan pengguna)
3. `rincian_pesanan` (FK ke pesanan dan layanan)
4. `pembayaran` (FK ke pesanan dan pengguna)
5. `promo` (FK ke pengguna)
6. `pengaturan` (mandiri)
7. `pengeluaran` (FK ke pengguna)

Migration bawaan Laravel untuk `users`, cache, dan jobs tetap dipertahankan sebagai infrastruktur framework. Autentikasi aplikasi menggunakan model `Pengguna` pada tabel `pengguna`.

## Model dan relasi
Semua model domain sudah memiliki `$fillable` dan casts yang diperlukan. Relasi utama:
- `Pelanggan hasMany Pesanan`; `Pesanan belongsTo Pelanggan`.
- `Pengguna hasMany Pesanan, Pembayaran, Promo, Pengeluaran`.
- `Pesanan hasMany RincianPesanan, Pembayaran`.
- `RincianPesanan belongsTo Pesanan dan Layanan`.
- `Layanan hasMany RincianPesanan`.
- `Pembayaran`, `Promo`, dan `Pengeluaran belongsTo Pengguna`.

## Seeder
`DatabaseSeeder` menyiapkan 2 akun dan 11 nama layanan yang sudah tercantum pada katalog proyek. Layanan tanpa harga yang telah dikonfirmasi disimpan nonaktif dan bernilai `0.00`; jangan menganggapnya sebagai harga jual final. Tidak ada pelanggan/pesanan contoh yang diklaim sebagai data transaksi nyata.

| Label UI | Username | Password awal |
|---|---|---|
| Admin (database: `owner`) | `owner` | `simianowner123` |
| Staff (database: `admin`) | `admin` | `simianadmin123` |

Seeder menggunakan `updateOrCreate` agar tidak menggandakan akun dan layanan saat dijalankan berulang.

## Verifikasi
Jalankan pada database lokal/pengujian, karena `migrate:fresh` menghapus semua tabel:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan migrate:status
```

Sebelum dipakai di produksi, ganti password awal dan konfirmasi harga layanan yang masih nonaktif kepada Owner.

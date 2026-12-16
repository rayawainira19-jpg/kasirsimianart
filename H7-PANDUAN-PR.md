# Panduan Branch dan Pull Request H7

## Aturan kelompok
- `main` hanya untuk kode yang sudah direview.
- Setiap anggota membuat branch fitur sendiri.
- Setiap anggota wajib mengirim minimal satu Pull Request.
- Reviewer harus anggota kelompok lain dan memberi review sebelum merge.

## Contoh branch anggota
- `feature/h7-backend-routing-auth`
- `feature/h7-frontend-layout-blade`
- `test/h7-auth-role-responsive`

## Perintah dasar
```bash
git checkout main
git pull origin main
git checkout -b feature/nama-fitur
# lakukan perubahan dan pengujian
git add .
git commit -m "feat: deskripsi perubahan"
git push -u origin feature/nama-fitur
```

Buka GitHub dan buat Pull Request dari branch fitur ke `main`. Jangan gunakan `git push origin main`.

## Template deskripsi PR
**Tujuan:**  
Jelaskan kebutuhan yang diselesaikan.

**Perubahan:**  
- ...
- ...

**Pengujian:**  
- [ ] `php artisan test`
- [ ] `php artisan route:list`
- [ ] Uji tampilan HP dan desktop
- [ ] Uji role dan akses URL langsung

**Reviewer:**  
Sebutkan anggota kelompok yang melakukan review.

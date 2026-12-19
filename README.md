# RIMBA RAYA – Toko Outdoor & Nutrisi Olahraga (Laravel 13)

Aplikasi **e-commerce** RIMBA RAYA: peralatan outdoor (tenda, carrier, camping), minuman energi, dan makanan protein.
Tampilan sederhana bergaya marketplace (sidebar kategori, banner, produk per kategori).
Tailwind CSS dipasang lewat **CDN**, jadi **tidak perlu npm**. Butuh koneksi internet saat membuka halaman.

## Kesesuaian dengan ketentuan

| Ketentuan | Status |
|---|---|
| a. Laravel 13, tanpa Livewire / package engine lain, Blade + Tailwind | Murni Laravel + Blade. Tailwind via CDN. Tidak ada Breeze/Jetstream/Filament. |
| b. Sistem informasi / e-commerce | E-commerce |
| c. Minimal 1 CRUD per mahasiswa | **4 modul CRUD lengkap** (lihat pembagian di bawah) |
| d. Halaman index berisi tabel + pencarian | Semua index admin: tabel + pencarian + pagination |
| e. Register, login, forgot password, logout | Ditulis manual (`app/Http/Controllers/Auth`) – nilai kelompok |
| f. Update ke GitHub sesuai timeline | Lihat panduan Git di bawah |
| g. Nilai tambah: API + Vue.js | Belum ada (opsional) |

## Pembagian CRUD (sesuaikan dengan jumlah anggota)

| Modul | Fitur | File utama |
|---|---|---|
| Anggota 1 – Kategori | tambah, daftar, edit, hapus, cari | `Admin/CategoryController`, `views/admin/categories` |
| Anggota 2 – Produk | + upload gambar, cari | `Admin/ProductController`, `views/admin/products` |
| Anggota 3 – Voucher | kode diskon, dipakai saat checkout | `Admin/VoucherController`, `views/admin/vouchers` |
| Anggota 4 – Pelanggan | kelola akun pembeli | `Admin/CustomerController`, `views/admin/customers` |
| (Tambahan) Pesanan | cari, ubah status, detail, hapus | `Admin/OrderController` |

## Instalasi

Kebutuhan: **PHP 8.3+**, Composer, MySQL (Laragon) atau SQLite.

```bash
# 1. Project Laravel 13 baru (tanpa starter kit)
composer create-project laravel/laravel RimbaRaya
cd RimbaRaya

# 2. Salin isi folder zip ini ke project (timpa file yang sama):
#    app/, database/, resources/views/, routes/web.php

# 3. Atur .env (lihat bagian Database di bawah), lalu:
php artisan migrate:fresh --seed
php artisan storage:link

# 4. Jalankan
php artisan serve
```
Buka http://localhost:8000 . **Tidak ada `npm install` / `npm run dev`.**
(Jika `npm run dev` masih berjalan dari sebelumnya, tutup dengan Ctrl+C.)

## Database MySQL (Laragon)
Buat database kosong `rimba_raya` di HeidiSQL, lalu di `.env`:
```env
APP_NAME="RIMBA RAYA"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rimba_raya
DB_USERNAME=root
DB_PASSWORD=
```
Cek dengan `php artisan config:clear` lalu `php artisan db:show` sebelum `migrate:fresh --seed`.

## Akun demo
| Peran | Email | Password |
|---|---|---|
| Admin | admin@rimbaraya.test | password |
| Pembeli | user@rimbaraya.test | password |

Voucher contoh: `RIMBA10` (10%, min. belanja Rp100.000) dan `TREKKING25K` (Rp25.000, min. Rp150.000).

## Ganti warna toko
Buka `resources/views/shop/layout.blade.php`, ubah nilai pada `tailwind.config` (warna `indigo` dipakai sebagai warna aksen
di seluruh halaman, saat ini hijau `#15803d`; untuk merah seperti contoh isi `#dc2626`).

## Lupa password
`.env` memakai `MAIL_MAILER=log`, jadi email reset ditulis ke `storage/logs/laravel.log`.
Cari baris berisi `reset-password/...` lalu buka link itu.

## Panduan GitHub
```bash
git init
git add . && git commit -m "chore: init laravel 13"
git branch -M main
git remote add origin https://github.com/<username>/<repo>.git
git push -u origin main
```
Satu branch per anggota/modul, commit kecil dan rutin sesuai timeline, lalu Pull Request ke `main`.

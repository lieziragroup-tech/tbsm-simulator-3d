# Panduan Instalasi & Pengujian Stress Test - TBSM Electrical Trainer 3D (Laravel 11 + MySQL)

## 1. Prasyarat Server Lokal (XAMPP / Laragon)
- PHP >= 8.2 (aktifkan ekstensi `pdo_mysql`, `mbstring`, `openssl`, dan `opcache`)
- MySQL 8 / MariaDB 10.6+
- Composer 2.x

## 2. Langkah Instalasi Cepat
1. Buat proyek Laravel 11 baru di folder `htdocs` atau `laragon/www`:
   ```bash
   composer create-project laravel/laravel tbsm-simulator
   cd tbsm-simulator
   ```
2. Salin seluruh isi folder arsip ZIP ini (`app/`, `database/`, `routes/`, `resources/`, `public/`, `tests/`) ke dalam folder `tbsm-simulator/` (timpa jika diminta).
3. Daftarkan alias middleware `role` di `bootstrap/app.php`:
   ```php
   ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias([
           'role' => \App\Http\Middleware\EnsureUserRole::class,
       ]);
   })
   ```
4. Atur koneksi database MySQL di file `.env` (`DB_DATABASE=tbsm_simulator`), buat database `tbsm_simulator` di phpMyAdmin, lalu jalankan:
   ```bash
   php artisan migrate --seed
   ```
   Seeder otomatis membuat:
   - Akun Admin (`ADM-001` / `admin123`), Guru (`GRU-001` / `guru123`), dan Siswa (`2411008` / `siswa123`).
   - 8 Subsistem, 25+ Master Komponen (terhubung ke 18 sprite 3D di `public/assets/trainer/sprites_png/`), 5 aturan Hazard Engine (L1-L5), dan **75 Skenario (35 Perakitan + 40 Troubleshooting)**.

## 3. Optimasi untuk Stress Test & Performance Test (50-100 Pengguna Bersamaan)
Aktifkan cache produksi Laravel sebelum menjalankan pengujian beban:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Jalankan uji beban menggunakan k6:
```bash
k6 run tests/stress/k6-stress-test.js
```

## 4. Upgrade Opsional ke Model 3D .GLB
Letakkan file `.glb` hasil Blender/Meshy/GrabCAD di `public/assets/models/<KODE_KOMPONEN>.glb` untuk menggantikan relief 3D foto-realistis pada komponen tertentu secara otomatis.

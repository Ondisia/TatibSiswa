# TertibSiswa

Sistem informasi monitoring tata tertib dan bimbingan konseling siswa berbasis **Laravel 13**.

Aplikasi ini dipakai oleh administrator sekolah serta Guru BK/Staf BK untuk mengelola data siswa, mencatat pelanggaran, menghitung akumulasi poin, menentukan sanksi, dan mendokumentasikan sesi bimbingan konseling.

## Fitur utama

### 1. Autentikasi, peran, dan profil

- Login memakai **NIP + kata sandi**; tidak ada pendaftaran publik.
- Tiga peran:
  - **Admin**: pengelola master data, pengguna, dan laporan global.
  - **BK**: pencatatan pelanggaran, rekam jejak siswa, dan bimbingan konseling.
  - **Staf BK**: akses pencatatan dan konseling seperti BK.
- Halaman profil: mengubah data diri, kata sandi, dan foto profil.
- Admin dapat membuat, mengubah, menonaktifkan/menghapus pengguna, serta **mereset kata sandi**. Kata sandi awal untuk akun baru/reset dapat diatur lewat `DEFAULT_USER_PASSWORD` di `.env` (default: `password123`).

### 2. Menu Admin

- **Dashboard** berisi ringkasan dan grafik (Chart.js dibundel bersama aset aplikasi).
- **Manajemen Pengguna**: CRUD pengguna, filter berdasarkan peran, pencarian nama/NIP, unggah avatar, dan reset kata sandi. Pengguna yang masih memiliki riwayat pelanggaran/konseling tidak bisa dihapus, cukup dinonaktifkan.
- **Master Jurusan & Kelas**: 6 jurusan (APHPi, RPL, DKV, TKJ, TPTL, DPB) dengan jenjang X, XI, XII. Kelas paralel (mis. `XI TKJ 2`) dapat dibuat otomatis saat import atau naik kelas.
- **Data Siswa**: CRUD siswa dengan NIS (NISN tidak dipakai), jenis kelamin, data orang tua, dan status `aktif`/`lulus`.
- **Impor Siswa dari Excel**: membaca berkas absensi `.xls`/`.xlsx` lewat perintah Artisan.
- **Naik Kelas Massal**: admin menandai siswa yang tetap di kelas; siswa lain otomatis naik X → XI → XII. Siswa XII yang tidak dipilih ditandai **lulus/alumni** dan riwayatnya tetap tersimpan.
- **Kategori Pelanggaran**: mengelola nama, level (Ringan/Sedang/Berat), bobot poin, dan deskripsi.
- **Laporan Global**: rekap pelanggaran dan konseling dengan filter rentang tanggal serta kelas.

### 3. Menu BK & Staf BK

- **Dashboard** ringkasan aktivitas BK.
- **Pencatatan Pelanggaran**: memilih siswa aktif dan kategori pelanggaran; poin kategori otomatis ditambahkan ke total poin siswa. Saran sanksi dihitung otomatis dari total poin dan dapat diubah sebelum disimpan.
- **Rekam Jejak Siswa**: menampilkan total poin, tier sanksi, riwayat pelanggaran, dan riwayat konseling per siswa.
- **Bimbingan Konseling**: mencatat tanggal, ringkasan masalah, hasil konseling, dan tindak lanjut; daftar dapat difilter per siswa.

### 4. Sanksi otomatis

Saran sanksi dihitung dari akumulasi total poin pelanggaran:

| Total poin | Sanksi |
| --- | --- |
| 0 – 29 | Pembinaan awal / pemantauan wali kelas |
| 30 – 49 | Teguran + panggilan orang tua |
| 50 – 74 | Surat Peringatan 1 (SP 1) |
| 75 – 99 | SP 2 + skorsing + pemanggilan orang tua |
| 100+ | SP 3 / dikembalikan ke orang tua / dikeluarkan |

Aturan ini terpusat di `app/Support/SanctionRule.php`.

### 5. Antarmuka

- Select2 aktif di seluruh dropdown (jurusan, kelas, siswa, kategori, peran, filter, dll.) dan dibundel via Vite tanpa CDN, sehingga tetap bisa dipakai saat pencarian diketik.
- Grafik memakai Chart.js yang juga dibundel bersama aset aplikasi.
- Validasi formulir, notifikasi flash, pagination, dan filter tersedia di halaman-halaman utama.

## Kebutuhan

- PHP 8.3 atau lebih baru dengan ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, `gd`, dan `intl`.
- Composer 2.
- Node.js 20+ dan npm.
- SQLite untuk lokal, atau MySQL/MariaDB untuk produksi.

## Instalasi lokal

```bash
composer install
cp .env.example .env
php artisan key:generate

# Database SQLite akan dibuat otomatis bila belum ada
touch database/database.sqlite

php artisan migrate:fresh --seed --force
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000` dan masuk dengan `ADMIN001` / `password123` (atau nilai `SEED_ADMIN_NIP` dan `SEED_ADMIN_PASSWORD` bila diatur di `.env`).

> `php artisan db:seed` dapat dijalankan ulang kapan saja untuk **mereset seluruh data aplikasi**. Seeder hanya membuat satu akun admin, master jurusan/kelas, dan 16 kategori pelanggaran. Tidak ada akun BK, siswa, pelanggaran, atau konseling contoh. Buat akun BK melalui menu **Manajemen Pengguna** sebelum mencatat pelanggaran.

Untuk hot reload saat pengembangan, jalankan `npm run dev` di terminal terpisah.

## Impor siswa dari Excel

Berkas absensi mentah **tidak disertakan di repository** karena berisi data siswa. Letakkan berkas Anda sendiri di root proyek atau tentukan pathnya:

```bash
# Menentukan path berkas sendiri
php artisan students:import-excel "path/ke/daftar-siswa.xlsx"

# Opsional: hapus data siswa lama terlebih dahulu
php artisan students:import-excel --fresh
```

Perintah ini:

- membaca setiap sheet yang namanya dikenali sebagai kelas;
- membuat kelas paralel yang belum ada (mis. `XI TKJ 2`);
- membuat/memperbarui siswa berdasarkan **kelas + nama**, sehingga bisa dijalankan ulang tanpa duplikat;
- mengambil identitas lokal dari kolom **NO INDUK** sebagai NIS (NISN tidak dipakai);
- menentukan jenis kelamin dari rombel (mis. `XI DKV 2 Pi` = putri), dengan fallback heuristik nama untuk berkas lain;
- mengabaikan baris tanpa nomor urut atau nama;
- melaporkan sheet yang dilewati, selisih jenis kelamin rombel vs nama, dan NIS duplikat yang dikosongkan.

Nama sheet rombel putri yang dikenali antara lain `X TKJ 2`, `X DKV 2`, `X RPL 2`, `X DPB`, `X APHPi`, `XI DKV 2 Pi`, `XI TKJ 2`, `XI DPB`, `XII DKV 2`, dan `XII DPB`.

## Deploy ke produksi

1. Salin `.env.production.example` menjadi `.env`, lalu isi nilai sebenarnya:
   - `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain.
   - `APP_KEY` dari hasil `php artisan key:generate`.
   - Koneksi database produksi.
   - `DEFAULT_USER_PASSWORD` yang kuat.
   - `SEED_ADMIN_NIP`, `SEED_ADMIN_NAME`, `SEED_ADMIN_EMAIL`, dan `SEED_ADMIN_PASSWORD` untuk akun administrator awal.
2. Pasang dependensi dan bangun aset:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```
3. Siapkan database dengan salah satu cara:
   - **Bersih / baru:**
     ```bash
     php artisan migrate --force
     php artisan db:seed --class=ProductionSeeder --force
     ```
   - **Dari database SQLite yang sudah ada:** buat database MySQL kosong, lalu export SQLite ke SQL dan import melalui phpMyAdmin. File dump **tidak disertakan di repository** karena memuat data sensitif. Pastikan tabel `migrations` ikut ter-import agar migrasi tidak dijalankan ulang.
4. Arahkan document root ke folder `public/` dan pastikan `storage/` serta `bootstrap/cache/` dapat ditulis oleh web server.
5. Aktifkan cache:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

`ProductionSeeder` hanya membuat satu akun admin jika belum ada, lalu mengisi master jurusan, kelas, dan kategori pelanggaran. Seeder ini tidak menghapus data yang sudah ada.

## Pengujian

```bash
php artisan test
```

Tes memakai database SQLite tersendiri dan `DatabaseSeeder` sebagai fixture dasar; akun BK dan siswa uji dibuat oleh helper `Tests\TestCase`.

## Catatan repository

File berikut sengaja tidak ikut committed dan ditangani melalui `.gitignore`:

- `.env` dan kredensial lokal;
- `node_modules/`, `vendor/`, dan hasil build Vite;
- berkas absensi Excel, arsip `.zip`, serta dump SQL produksi;
- avatar hasil unggahan pengguna (`public/images/avatars/avatar_*`);
- log dan cache PHPUnit/aplikasi.

## Pengembang

Dikembangkan oleh [Ondisia](https://ondisia.com) &bull; [Instagram @black_domon](https://instagram.com/black_domon).

# SIMAWA — Sistem Informasi Mahasiswa Universitas Werkudara

SIMAWA adalah aplikasi manajemen akademik berbasis Laravel untuk Universitas Werkudara. Aplikasi menyediakan panel administrator (Filament) dan portal mahasiswa untuk pengisian Kartu Rencana Studi (KRS), melihat jadwal kuliah, serta mencetak KRS dalam format PDF.

## Fitur

### Portal Mahasiswa

- Login menggunakan NIM atau username.
- Dashboard ringkasan akademik: program studi, semester, total SKS kumulatif, KRS aktif, dan IPK.
- Pengisian dan pembaruan KRS dengan validasi server-side:
  - hanya jadwal pada tahun akademik aktif;
  - mata kuliah sesuai program studi mahasiswa;
  - mata kuliah dan jadwal harus aktif;
  - tidak boleh memilih mata kuliah yang sama dua kali;
  - total SKS tidak melebihi batas SKS periode aktif;
  - deteksi bentrok jadwal (hari dan jam).
- Penghitung SKS, penanda bentrok, dan penonaktifan duplikat secara real-time di halaman KRS.
- Jadwal kuliah mingguan.
- Pratinjau dan unduh KRS sebagai PDF (DomPDF, ukuran A4).

### Panel Administrator (`/admin`)

- Login khusus administrator.
- Dashboard statistik: jumlah mahasiswa, program studi, dosen, mata kuliah, ruang kelas, serta status pengisian KRS.
- CRUD data master:
  - Program Studi
  - Mahasiswa (sekaligus membuat/mengelola akun login mahasiswa)
  - Dosen
  - Mata Kuliah
  - Ruang Kelas
  - Tahun Akademik (hanya satu periode yang dapat aktif)
  - Jadwal Kuliah (validasi bentrok dosen dan ruang kelas)
- Monitoring KRS seluruh mahasiswa dengan filter program studi dan tahun akademik.
- Detail KRS, pratinjau, cetak, dan unduh PDF.

## Teknologi

- PHP 8.2, Laravel 12
- MySQL / MariaDB
- Filament 3 (panel administrator)
- Tailwind CSS 4 + Vite
- Blade + Alpine.js
- barryvdh/laravel-dompdf

## Kebutuhan

- PHP >= 8.2 dengan ekstensi standar Laravel
- Composer 2
- Node.js 22+ dan npm
- MySQL 8+ atau MariaDB 10.4+

## Instalasi

Jalankan seluruh perintah dari direktori `simawa/`.

1. Pasang dependensi PHP:

   ```bash
   composer install
   ```

2. Siapkan environment:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL bernama `simawa`, lalu sesuaikan konfigurasi berikut di `.env`:

   ```env
   APP_NAME=SIMAWA
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=simawa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate:fresh --seed
   ```

5. Pasang dependensi frontend dan build aset:

   ```bash
   npm install
   npm run build
   ```

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Atau jalankan server, queue listener, log viewer, dan Vite sekaligus:

   ```bash
   composer run dev
   ```

Akses aplikasi di `http://127.0.0.1:8000`.

## Akun Demo

| Peran | Username / NIM | Kata Sandi | Akses |
| --- | --- | --- | --- |
| Administrator | `admin` | `Admin123!` | `/admin` |
| Mahasiswa | `2026010001` | `Mahasiswa123!` | `/` |
| Mahasiswa | `2026010002` | `Mahasiswa123!` | `/` (sudah memiliki KRS) |
| Mahasiswa | `2026010003` | `Mahasiswa123!` | `/` (sudah memiliki KRS) |
| Mahasiswa | `2026010004` | `Mahasiswa123!` | `/` (sudah memiliki KRS) |

Mahasiswa lain menggunakan pola NIM `2026010005`–`2026010010` dengan kata sandi yang sama.

> Ganti kata sandi akun demo sebelum digunakan di lingkungan produksi.

## Alur KRS

1. Mahasiswa login di halaman utama menggunakan NIM.
2. Buka menu **KRS**.
3. Pilih mata kuliah yang tersedia. Sistem menandai bentrok jadwal dan menolak duplikat mata kuliah.
4. Simpan KRS. Validasi dilakukan kembali di server.
5. Gunakan **Pratinjau KRS** atau **Unduh PDF** untuk mencetak KRS.

Administrator dapat memantau seluruh KRS melalui menu **Akademik → KRS** dan mencetak KRS mahasiswa dari halaman detail.

## Perintah Berguna

```bash
php artisan test                  # menjalankan seluruh test
php artisan test --filter=Simawa # menjalankan smoke test SIMAWA
composer test                     # clear config + test
vendor/bin/pint                   # format kode PHP
php artisan migrate:fresh --seed  # reset database + data demo
npm run build                     # build aset produksi
php artisan optimize:clear        # bersihkan cache config/route/view
```

## Struktur Penting

```text
app/
├── Filament/
│   ├── Pages/Auth/Login.php          # login panel administrator
│   ├── Resources/                    # CRUD panel administrator
│   └── Widgets/AdminStatsOverview.php
├── Http/
│   ├── Controllers/AuthController.php
│   ├── Controllers/Mahasiswa/        # dashboard, KRS, jadwal
│   ├── Controllers/Admin/            # cetak KRS administrator
│   └── Middleware/EnsureUserHasRole.php
├── Models/                           # User, Mahasiswa, Krs, dll.
└── Services/KrsService.php           # validasi & penyimpanan KRS

database/
├── migrations/                       # skema akademik
└── seeders/DatabaseSeeder.php        # data demo

resources/views/
├── welcome.blade.php                 # landing + login
├── layouts/mahasiswa.blade.php
├── mahasiswa/                        # dashboard, KRS, jadwal
└── pdf/krs.blade.php                 # dokumen KRS / pratinjau cetak

tests/Feature/SimawaSmokeTest.php     # smoke test alur utama
```

## Catatan PDF

- Logo Universitas Werkudara disimpan di `public/images/logo-werkudara.svg`.
- KRS dapat dipratinjau di browser (HTML) atau diunduh sebagai PDF dengan menambahkan parameter `?download=1` pada URL cetak.
- Mahasiswa harus menyimpan KRS terlebih dahulu sebelum mencetak.

## Lisensi

Aplikasi ini dikembangkan untuk kebutuhan internal Universitas Werkudara. Framework Laravel menggunakan lisensi MIT.

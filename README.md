# Dear Nails --- Sistem Informasi Nail Art & Reservasi

Dear Nails merupakan aplikasi web untuk pengelolaan layanan nail art dan
proses reservasi pelanggan. Aplikasi ini dibangun menggunakan Laravel
dan menyediakan akses berdasarkan tiga peran pengguna, yaitu **Admin**,
**Customer**, dan **Nailist**.

README ini berisi gambaran fitur, teknologi, persiapan lingkungan,
instalasi, konfigurasi database, akun awal dari seeder, serta cara
menjalankan automated testing.

------------------------------------------------------------------------

## 1. Fitur Aplikasi

### Guest

-   Melihat halaman beranda.
-   Melihat katalog layanan dan detail layanan.
-   Melakukan login atau registrasi.

### Customer

-   Mengakses dashboard customer.
-   Membuat reservasi dengan memilih paket layanan, layanan tambahan,
    nailist, dan jadwal yang tersedia.
-   Melihat daftar dan detail reservasi miliknya.
-   Melakukan pembayaran uang muka (DP) dan mengunggah bukti pembayaran.
-   Melihat riwayat pembayaran.
-   Mengajukan pembatalan reservasi.
-   Mengajukan konsultasi nail art dengan mengunggah foto kondisi kuku
    dan, bila ada, foto referensi.
-   Melihat respons/rekomendasi nailist dan menyelesaikan konsultasi.

### Nailist

-   Mengakses dashboard khusus nailist.
-   Melihat reservasi yang ditugaskan kepadanya.
-   Melihat detail reservasi yang menjadi tanggung jawabnya.
-   Memberikan respons terhadap konsultasi yang ditugaskan kepadanya.

### Admin

-   Mengelola kategori layanan.
-   Mengelola data layanan, termasuk harga, durasi, model, deskripsi,
    status aktif, dan gambar.
-   Mengelola data nailist beserta akun login yang terhubung.
-   Mengelola jadwal nailist.
-   Mengonfirmasi atau menolak reservasi.
-   Memproses perubahan status pengerjaan reservasi.
-   Memverifikasi pembayaran DP dan mencatat pelunasan.
-   Melihat dan memproses pengajuan pembatalan.
-   Mengelola/meninjau konsultasi sesuai hak akses yang tersedia.
-   Melihat laporan layanan terlaris.

------------------------------------------------------------------------

## 2. Teknologi yang Digunakan

  Komponen                     Teknologi
  ---------------------------- --------------------------------------------------
  Backend                      PHP dan Laravel
  Framework                    Laravel 13
  Bahasa pemrograman           PHP 8.3 atau lebih baru
  Database aplikasi            PostgreSQL (konfigurasi lokal dapat disesuaikan)
  Database automated testing   SQLite in-memory melalui `phpunit.xml`
  Frontend                     Blade, Bootstrap 5, Sass, JavaScript
  Asset bundler                Vite
  Dependency PHP               Composer
  Dependency frontend          npm

Versi framework dan kebutuhan PHP mengikuti konfigurasi `composer.json`
pada project.

------------------------------------------------------------------------

## 3. Persyaratan Menjalankan Project

Pastikan perangkat sudah memiliki: - PHP 8.3 atau lebih baru. -
Composer. - PostgreSQL dan alat pengelolaan database, misalnya
pgAdmin. - Node.js dan npm. - Ekstensi PHP yang dibutuhkan Laravel dan
driver PostgreSQL (`pdo_pgsql`). - Git (jika project diambil dari
repository).

Untuk pengguna Windows, project dapat dijalankan menggunakan Laragon
selama versi PHP dan ekstensi yang digunakan sesuai persyaratan.

------------------------------------------------------------------------

## 4. Instalasi Project

### 4.1. Clone repository

Jika project diambil dari GitHub:

``` bash
git clone <URL-REPOSITORY>
cd nail-art
```

Jika project sudah tersedia secara lokal, buka terminal pada folder
utama project.

### 4.2. Install dependency

``` bash
composer install
npm install
```

### 4.3. Buat file environment

Salin `.env.example` menjadi `.env`.

Windows Git Bash:

``` bash
cp .env.example .env
```

Windows Command Prompt:

``` cmd
copy .env.example .env
```

### 4.4. Generate application key

``` bash
php artisan key:generate
```

### 4.5. Konfigurasi database

Buat database baru melalui PostgreSQL atau pgAdmin. Setelah itu,
sesuaikan bagian database pada file `.env`.

Contoh konfigurasi PostgreSQL:

``` env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dear_nails
DB_USERNAME=postgres
DB_PASSWORD=password_postgresql
```

Ganti nama database, username, dan password sesuai konfigurasi
PostgreSQL pada perangkat masing-masing. Jangan mengunggah file `.env`
yang berisi kredensial pribadi ke repository.

### 4.6. Jalankan migration dan seeder

``` bash
php artisan migrate --seed
```

Perintah tersebut membuat struktur tabel dan mengisi data awal yang
disediakan oleh `DatabaseSeeder`.

### 4.7. Buat symbolic link untuk file publik

``` bash
php artisan storage:link
```

Perintah ini diperlukan agar file yang disimpan pada disk `public` dapat
diakses melalui direktori publik aplikasi.

### 4.8. Build asset frontend

Untuk menyiapkan asset:

``` bash
npm run build
```

Selama pengembangan, asset dapat dijalankan menggunakan:

``` bash
npm run dev
```

### 4.9. Jalankan aplikasi

``` bash
php artisan serve
```

Buka alamat lokal yang ditampilkan oleh Artisan pada browser.

------------------------------------------------------------------------

## 5. Akun Awal dari Seeder

`UserSeeder` menyediakan akun pengujian berikut. Akun ini ditujukan
untuk kebutuhan pengembangan dan demonstrasi lokal.

  Role                 Email                     Password
  -------------------- ------------------------- -----------------
  Admin                `admin@nailart.test`      `Admin12345`
  Customer             `customer@nailart.test`   `Customer12345`
  Nailist --- Alicia   `alicia@nailart.test`     `Alicia12345`
  Nailist --- Bella    `bella@nailart.test`      `Bella12345`
  Nailist --- Clara    `clara@nailart.test`      `Clara12345`

Password disimpan dalam bentuk hash melalui mekanisme hashing Laravel.
Untuk penggunaan di luar lingkungan demonstrasi, ganti kredensial awal
dan jangan gunakan password seeder sebagai password produksi.

Seeder juga menyiapkan role, kategori layanan, layanan contoh, data
nailist, serta jadwal nailist.

------------------------------------------------------------------------

## 6. Role dan Pembatasan Akses

Aplikasi menggunakan tiga role utama:

-   `admin`
-   `customer`
-   `nailist`

Middleware role didefinisikan pada:

``` text
app/Http/Middleware/CheckRole.php
```

Alias middleware `role` didaftarkan pada:

``` text
bootstrap/app.php
```

Contoh penggunaan middleware pada route:

``` php
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Route khusus Admin
});
```

Middleware memeriksa pengguna yang sedang login, mengambil role dari
relasi `user_roles` dan `roles`, lalu memastikan role tersebut termasuk
role yang diizinkan oleh route. Akun Nailist juga diperiksa status aktif
dan keterhubungannya dengan data Nailist.

Autentikasi login ditangani oleh controller pada:

``` text
app/Http/Controllers/Auth/LoginController.php
```

------------------------------------------------------------------------

## 7. Struktur Database

Tabel utama aplikasi berdasarkan migration:

  Tabel                Kegunaan
  -------------------- ------------------------------------------------
  `users`              Menyimpan akun pengguna
  `roles`              Menyimpan daftar role
  `user_roles`         Menghubungkan akun dengan role
  `kategori_layanan`   Menyimpan kategori layanan
  `layanan`            Menyimpan katalog layanan nail art
  `nailist`            Menyimpan data nailist dan akun yang terhubung
  `jadwal_nailist`     Menyimpan jadwal kerja nailist
  `reservasi`          Menyimpan transaksi reservasi
  `detail_reservasi`   Menyimpan rincian layanan dalam reservasi
  `pembayaran`         Menyimpan pembayaran DP dan pelunasan
  `pembatalan`         Menyimpan pengajuan dan keputusan pembatalan
  `konsultasi`         Menyimpan pengajuan konsultasi dan responsnya

Relasi antartabel diterapkan menggunakan foreign key pada migration
untuk menjaga keterhubungan dan integritas data. Tabel pendukung bawaan
Laravel, seperti cache, sessions, dan jobs, juga dibuat melalui
migration sesuai konfigurasi project.

------------------------------------------------------------------------

## 8. Automated Testing

Project menyediakan automated testing menggunakan PHPUnit dan Laravel
testing framework.

Konfigurasi pengujian berada pada:

``` text
phpunit.xml
```

Pengujian menggunakan SQLite in-memory (`:memory:`), sehingga database
testing terpisah dari database aplikasi yang dikonfigurasi pada `.env`.

### Menjalankan seluruh pengujian

``` bash
php artisan test
```

### Menjalankan pengujian berdasarkan nama test

``` bash
php artisan test --filter=AuthenticationAndRoleTest
php artisan test --filter=AllModulesFeatureTest
```

### Cakupan pengujian

Pengujian mencakup: - Autentikasi: login, logout, validasi password, dan
password hashing. - Role dan middleware: pembatasan akses berdasarkan
role. - Master data: kategori layanan, layanan, nailist, dan jadwal
nailist. - Reservasi: pembuatan reservasi dan validasi layanan/jadwal. -
Konfirmasi reservasi: konfirmasi dan penolakan. - Pembayaran: pengiriman
bukti DP, verifikasi, dan pencatatan pelunasan. - Pembatalan: pengajuan,
persetujuan, dan penolakan. - Konsultasi: pengajuan, respons nailist,
dan penyelesaian konsultasi. - Laporan: akses laporan dan pembatasan hak
akses.

### Hasil pengujian terakhir

Berdasarkan eksekusi `php artisan test` pada lingkungan pengembangan
project:

  Hasil                 Jumlah
  -------------- -------------
  Tests passed              28
  Assertions               110
  Tests failed               0
  Durasi           12,15 detik

Hasil tersebut merupakan hasil pengujian pada saat dokumentasi ini
disusun. Jalankan kembali perintah testing setelah ada perubahan kode
untuk memperoleh hasil terbaru.

------------------------------------------------------------------------

## 9. Struktur Direktori Penting

``` text
nail-art/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   └── images/
├── resources/
│   ├── js/
│   ├── sass/
│   └── views/
├── routes/
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── composer.json
├── package.json
└── phpunit.xml
```

------------------------------------------------------------------------

## 10. Perintah Artisan yang Sering Digunakan

  ------------------------------------------------------------------------
  Perintah                             Kegunaan
  ------------------------------------ -----------------------------------
  `php artisan serve`                  Menjalankan server lokal

  `php artisan migrate`                Menjalankan migration

  `php artisan migrate:status`         Melihat status migration

  `php artisan migrate:rollback`       Membatalkan batch migration
                                       terakhir

  `php artisan db:seed`                Menjalankan seeder

  `php artisan migrate:fresh --seed`   Menghapus dan membuat ulang seluruh
                                       tabel, lalu menjalankan seeder

  `php artisan route:list`             Melihat daftar route

  `php artisan storage:link`           Membuat symbolic link storage

  `php artisan test`                   Menjalankan automated testing

  `npm run dev`                        Menjalankan Vite dalam mode
                                       pengembangan

  `npm run build`                      Build asset frontend
  ------------------------------------------------------------------------

**Perhatian:** `php artisan migrate:fresh --seed` menghapus seluruh
tabel beserta datanya pada database yang sedang aktif. Gunakan hanya
pada database pengembangan yang memang boleh di-reset.

------------------------------------------------------------------------

## 11. Catatan Keamanan

-   Jangan membagikan file `.env` karena berisi konfigurasi dan
    kredensial lokal.
-   Password pengguna diproses menggunakan hashing Laravel.
-   Route dibatasi menggunakan autentikasi dan middleware role.
-   Validasi input diterapkan pada proses pengelolaan data dan
    transaksi.
-   File bukti pembayaran dan foto konsultasi ditangani melalui
    mekanisme penyimpanan file Laravel.
-   Akun bawaan seeder hanya untuk pengujian atau demonstrasi lokal.

------------------------------------------------------------------------

## 12. Tim Pengembang

Project ini dikembangkan secara berkelompok untuk memenuhi tugas/proyek
UAS mata kuliah Framework.

**Nama aplikasi:** Dear Nails\
**Jenis aplikasi:** Sistem informasi layanan nail art dan reservasi
berbasis web\
**Framework:** Laravel 13

------------------------------------------------------------------------

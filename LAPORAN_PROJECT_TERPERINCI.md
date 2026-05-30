# Laporan Project Terperinci

## 1. Pendahuluan

### 1.1 Latar Belakang

Hotel membutuhkan pengelolaan persediaan barang yang tertib agar operasional berjalan lancar. Barang seperti perlengkapan kamar, alat kebersihan, bahan habis pakai, dan perlengkapan administrasi harus tercatat dengan baik. Jika pencatatan stok masih manual, maka risiko yang sering muncul adalah:

- stok tidak akurat
- keterlambatan restock
- histori barang masuk dan keluar sulit dilacak
- laporan sulit dibuat
- pengawasan barang menjadi lemah

Project ini dibangun untuk menjawab kebutuhan tersebut melalui aplikasi inventory berbasis web yang dapat digunakan oleh admin gudang atau admin logistik hotel.

### 1.2 Tujuan Project

Tujuan utama project ini adalah:

- mencatat data kategori dan data barang
- mencatat transaksi barang masuk
- mencatat transaksi barang keluar
- memantau kondisi stok secara real-time
- menampilkan dashboard ringkasan inventori
- membuat laporan stok dan transaksi dalam format PDF

### 1.3 Ruang Lingkup

Ruang lingkup implementasi yang ditemukan pada repo ini meliputi:

- sistem login admin
- panel admin inventory berbasis Filament
- master data kategori
- master data barang
- upload foto barang
- transaksi barang masuk
- transaksi barang keluar
- monitoring stok
- laporan stok, barang masuk, barang keluar, dan stok minimum
- dashboard analitik

Sistem ini belum menyediakan frontend publik untuk tamu hotel atau user umum, karena route `/` langsung diarahkan ke `/admin`.

## 2. Gambaran Umum Project

### 2.1 Nama Sistem

Nama sistem berdasarkan konfigurasi aplikasi adalah:

`Sistem Inventory Barang Tahuna Beach Hotel & Resort`

### 2.2 Jenis Aplikasi

Project ini adalah aplikasi:

- berbasis web
- berorientasi admin internal
- server-rendered
- menggunakan panel admin modern

### 2.3 Teknologi yang Digunakan

#### Backend

- PHP 8.2
- Laravel 12
- Eloquent ORM
- Filament 4
- DomPDF

#### Database

- MySQL sebagai database aktif pada `.env`
- SQLite tersedia di repo, tetapi bukan konfigurasi utama runtime saat ini

#### Frontend

- Blade
- Livewire melalui Filament
- Tailwind CSS 4
- Vite
- Axios

### 2.4 Struktur Modul

Modul utama yang terdeteksi:

- Dashboard
- Kategori Barang
- Data Barang
- Barang Masuk
- Barang Keluar
- Monitoring Stok
- Laporan

## 3. Analisis Sistem Berjalan di Repo

### 3.1 Struktur Folder Penting

Folder penting pada project:

- `app/Models` untuk model data
- `app/Filament/Resources` untuk CRUD admin
- `app/Filament/Pages` untuk halaman khusus seperti laporan dan monitoring
- `app/Filament/Widgets` untuk dashboard
- `database/migrations` untuk struktur database
- `resources/views` untuk Blade view
- `resources/css` dan `resources/js` untuk asset frontend
- `routes/web.php` untuk route web utama

### 3.2 Alur Akses Aplikasi

Alur akses saat ini:

1. User membuka `/`
2. Sistem redirect ke `/admin`
3. User login melalui halaman login Filament
4. Setelah login, user masuk ke dashboard inventory
5. User dapat mengelola kategori, barang, transaksi, monitoring, dan laporan

### 3.3 Aktor Sistem

Aktor utama yang tampak dari implementasi saat ini adalah:

- `Admin Gudang`

Peran ini memiliki akses ke seluruh modul inventori. Pada implementasi sekarang belum terlihat pembagian role terpisah seperti supervisor, manager, atau staff gudang.

## 4. Analisis Kebutuhan Sistem

### 4.1 Kebutuhan Fungsional

Kebutuhan fungsional yang sudah diwujudkan:

1. Sistem harus menyediakan login admin.
2. Sistem harus menyediakan CRUD kategori barang.
3. Sistem harus menyediakan CRUD data barang.
4. Sistem harus memungkinkan upload foto barang.
5. Sistem harus mencatat stok awal dan stok minimum.
6. Sistem harus mencatat transaksi barang masuk.
7. Sistem harus mencatat transaksi barang keluar.
8. Sistem harus menolak transaksi barang keluar jika jumlah melebihi stok tersedia.
9. Sistem harus memperbarui stok barang otomatis saat transaksi masuk atau keluar dilakukan.
10. Sistem harus menyesuaikan kembali stok bila transaksi diedit atau dihapus.
11. Sistem harus menyediakan monitoring stok aman, menipis, dan habis.
12. Sistem harus menyediakan dashboard statistik.
13. Sistem harus menyediakan filter data transaksi berdasarkan periode.
14. Sistem harus menampilkan preview laporan.
15. Sistem harus mengunduh laporan dalam format PDF.

### 4.2 Kebutuhan Non-Fungsional

Kebutuhan non-fungsional yang relevan:

- antarmuka harus mudah digunakan admin gudang
- sistem harus cukup cepat saat membuka data barang dan dashboard
- data stok harus konsisten
- sistem harus aman melalui autentikasi login
- data harus dapat dicadangkan melalui database
- tampilan harus tetap nyaman di desktop dan masih layak di mobile

## 5. Rancangan Sistem

Bagian ini merupakan kombinasi antara:

- rancangan yang benar-benar terimplementasi pada repo
- penyusunan rancangan sistem formal berdasarkan implementasi tersebut

### 5.1 Arsitektur Sistem

Arsitektur sistem dapat dijelaskan sebagai berikut:

```text
Pengguna Admin
    |
    v
Browser
    |
    v
Laravel Route / Filament Panel
    |
    +--> Filament Resources / Pages / Widgets
    |
    +--> Model Eloquent
    |
    +--> Database MySQL
    |
    +--> Storage Public untuk foto barang
    |
    +--> DomPDF untuk generate laporan PDF
```

### 5.2 Pola Arsitektur Aplikasi

Pola arsitektur yang dipakai adalah pola aplikasi web Laravel standar:

- `Presentation Layer`
  berupa Filament panel, Blade view, tabel, form, chart, dan widget

- `Application Layer`
  berupa Page, Resource, dan logic transaksi pada class create/edit Filament

- `Data Layer`
  berupa model Eloquent, migration, dan database MySQL

### 5.3 Komponen Utama Sistem

#### Komponen 1. Autentikasi Admin

Fungsi:

- memverifikasi user sebelum mengakses panel admin
- menjaga agar modul inventory hanya dapat diakses oleh user terdaftar

Implementasi:

- Filament login
- tabel `users`
- session driver database

#### Komponen 2. Master Data Kategori

Fungsi:

- menyimpan kelompok barang
- membantu pengelompokan laporan dan filter

Implementasi:

- `Category` model
- `CategoryResource`

#### Komponen 3. Master Data Barang

Fungsi:

- menyimpan identitas barang
- menyimpan stok aktif
- menyimpan stok minimum
- menyimpan lokasi simpan
- menyimpan foto barang

Implementasi:

- `Item` model
- `ItemResource`
- upload file ke disk `public`

#### Komponen 4. Transaksi Barang Masuk

Fungsi:

- mencatat penambahan stok
- menyimpan histori kapan barang masuk dan oleh siapa dibuat

Implementasi:

- `StockIn` model
- `StockInResource`
- `CreateStockIn`
- `EditStockIn`

#### Komponen 5. Transaksi Barang Keluar

Fungsi:

- mencatat pengurangan stok
- menyimpan histori barang keluar
- menyimpan tujuan penggunaan barang

Implementasi:

- `StockOut` model
- `StockOutResource`
- `CreateStockOut`
- `EditStockOut`

#### Komponen 6. Monitoring Stok

Fungsi:

- menampilkan daftar barang beserta status stok
- memudahkan admin mengetahui barang aman, menipis, atau habis

Implementasi:

- page `MonitoringStock`

#### Komponen 7. Dashboard Analitik

Fungsi:

- memberi ringkasan kondisi inventori
- memberi visualisasi pergerakan stok
- membantu pengambilan keputusan cepat

Implementasi:

- `InventoryStatsOverview`
- `StockMovementChart`
- `StockStatusChart`
- `MonthlyMovementChart`
- `TopItemsChart`
- `ItemsTableWidget`
- `LowStockItemsTable`

#### Komponen 8. Laporan PDF

Fungsi:

- menghasilkan laporan stok dan transaksi
- mendukung dokumentasi operasional

Implementasi:

- page `Reports`
- view preview laporan
- DomPDF

### 5.4 Rancangan Use Case

#### Aktor

- Admin Gudang

#### Use Case Utama

1. Login ke sistem
2. Mengelola kategori barang
3. Mengelola data barang
4. Menambahkan transaksi barang masuk
5. Menambahkan transaksi barang keluar
6. Mengedit transaksi barang masuk
7. Mengedit transaksi barang keluar
8. Memantau status stok
9. Melihat dashboard statistik
10. Membuat dan mengunduh laporan PDF

### 5.5 Deskripsi Use Case

#### Use Case: Kelola Data Barang

Tujuan:

- menambah, melihat, mengubah data barang

Input:

- nama barang
- kategori
- satuan
- stok awal
- stok minimum
- lokasi simpan
- keterangan
- foto barang

Output:

- data barang tersimpan ke tabel `items`

#### Use Case: Catat Barang Masuk

Tujuan:

- menambah histori barang masuk dan menaikkan stok

Input:

- item
- tanggal
- jumlah
- catatan

Output:

- data tersimpan ke tabel `stock_ins`
- stok pada tabel `items` bertambah

#### Use Case: Catat Barang Keluar

Tujuan:

- menambah histori barang keluar dan mengurangi stok

Input:

- item
- tanggal
- jumlah
- tujuan
- catatan

Output:

- data tersimpan ke tabel `stock_outs`
- stok pada tabel `items` berkurang
- transaksi ditolak jika quantity lebih besar dari stok

#### Use Case: Cetak Laporan

Tujuan:

- menampilkan preview dan file PDF berdasarkan filter

Input:

- jenis laporan
- tanggal awal
- tanggal akhir
- kategori

Output:

- preview tabel di halaman laporan
- file PDF yang dapat diunduh

### 5.6 Activity Flow Sistem

#### Alur Login

```text
Admin membuka /admin
-> sistem menampilkan form login
-> admin mengisi email dan password
-> sistem memverifikasi user
-> jika valid masuk dashboard
-> jika tidak valid tampil pesan error
```

#### Alur Tambah Barang Masuk

```text
Admin membuka menu Barang Masuk
-> pilih tambah data
-> isi item, tanggal, quantity, note
-> simpan
-> sistem simpan ke stock_ins
-> sistem tambah items.stock
-> data tampil di tabel transaksi
```

#### Alur Tambah Barang Keluar

```text
Admin membuka menu Barang Keluar
-> pilih tambah data
-> pilih item
-> sistem tampilkan stok tersedia
-> admin isi tanggal, quantity, tujuan, note
-> simpan
-> sistem validasi quantity <= stock
-> sistem simpan ke stock_outs
-> sistem kurangi items.stock
-> data tampil di tabel transaksi
```

#### Alur Monitoring Stok

```text
Admin membuka Monitoring Stok
-> sistem baca data items dan category
-> sistem hitung status:
   stock = 0 -> Habis
   stock <= minimum_stock -> Menipis
   stock > minimum_stock -> Aman
-> tampilkan tabel monitoring
```

#### Alur Laporan

```text
Admin membuka menu Laporan
-> pilih jenis laporan dan filter
-> sistem query data sesuai filter
-> sistem tampilkan preview
-> admin klik Download PDF
-> sistem generate PDF
-> file diunduh
```

### 5.7 Data Flow Utama

#### Data Flow Barang Masuk

```text
Form Barang Masuk
-> validasi input
-> insert stock_ins
-> update items.stock = items.stock + quantity
-> update dashboard dan monitoring
```

#### Data Flow Barang Keluar

```text
Form Barang Keluar
-> ambil stok item
-> validasi quantity
-> insert stock_outs
-> update items.stock = items.stock - quantity
-> update dashboard dan monitoring
```

## 6. Rancangan Database

### 6.1 DBMS

Database aktif yang dipakai project ini adalah:

- MySQL

### 6.2 Entity Utama

Entity utama pada sistem:

- users
- categories
- items
- stock_ins
- stock_outs

Entity pendukung Laravel:

- sessions
- cache
- cache_locks
- jobs
- job_batches
- failed_jobs
- password_reset_tokens

### 6.3 ERD Konseptual

```text
users (1) ----< stock_ins
users (1) ----< stock_outs

categories (1) ----< items

items (1) ----< stock_ins
items (1) ----< stock_outs
```

### 6.4 Deskripsi Tabel Inti

#### Tabel `users`

Fungsi:

- menyimpan akun admin

Field penting:

- `id`
- `name`
- `email`
- `password`

#### Tabel `categories`

Fungsi:

- menyimpan jenis atau kelompok barang

Field penting:

- `id`
- `name`
- `description`

#### Tabel `items`

Fungsi:

- menyimpan master data barang
- menyimpan stok aktif

Field penting:

- `id`
- `name`
- `category_id`
- `unit`
- `stock`
- `minimum_stock`
- `storage_location`
- `description`
- `image_path`

#### Tabel `stock_ins`

Fungsi:

- menyimpan histori penambahan stok

Field penting:

- `id`
- `item_id`
- `date`
- `quantity`
- `note`
- `created_by`

#### Tabel `stock_outs`

Fungsi:

- menyimpan histori pengurangan stok

Field penting:

- `id`
- `item_id`
- `date`
- `quantity`
- `destination`
- `note`
- `created_by`

### 6.5 Relasi Database

Relasi yang diterapkan:

- `items.category_id` mengacu ke `categories.id`
- `stock_ins.item_id` mengacu ke `items.id`
- `stock_ins.created_by` mengacu ke `users.id`
- `stock_outs.item_id` mengacu ke `items.id`
- `stock_outs.created_by` mengacu ke `users.id`

Constraint yang digunakan:

- `cascadeOnUpdate()`
- `restrictOnDelete()`

Maknanya:

- perubahan id parent akan memperbarui relasi
- data parent tidak bisa dihapus sembarangan jika masih dipakai child

### 6.6 Normalisasi Sederhana

Secara umum struktur database sudah cukup baik untuk kebutuhan sistem inventory dasar:

- kategori dipisah dari barang
- histori barang masuk dipisah dari barang keluar
- user dipisah dari transaksi
- tidak ada pengulangan data kategori atau user secara berlebihan

Namun ada satu keputusan desain penting:

- stok saat ini disimpan langsung di tabel `items`

Keuntungan:

- pembacaan stok lebih cepat
- dashboard dan monitoring lebih ringan

Konsekuensi:

- aplikasi harus menjaga konsistensi stok dengan sangat hati-hati

### 6.7 Rancangan Query Utama

Contoh kebutuhan query:

1. Menampilkan semua barang beserta kategori.
2. Menampilkan barang dengan stok di bawah minimum.
3. Menampilkan total transaksi masuk per periode.
4. Menampilkan total transaksi keluar per periode.
5. Menampilkan top 5 barang paling sering keluar.
6. Menampilkan laporan stok berdasarkan kategori.

## 7. Rancangan Backend

### 7.1 Model

Model yang digunakan:

- `Category`
- `Item`
- `StockIn`
- `StockOut`
- `User`

Masing-masing model menggunakan relasi Eloquent agar query data lebih sederhana dan konsisten.

### 7.2 Business Logic

#### Logika stok masuk

Saat transaksi `stock_in` dibuat:

- sistem menyimpan histori transaksi
- sistem menambah stok item

Saat transaksi `stock_in` diedit:

- jika quantity berubah, selisih stok disesuaikan
- jika item berubah, stok item lama dikurangi dan item baru ditambah

Saat transaksi `stock_in` dihapus:

- stok item dikurangi kembali

#### Logika stok keluar

Saat transaksi `stock_out` dibuat:

- sistem memeriksa ketersediaan stok
- jika valid, transaksi disimpan
- stok item dikurangi

Saat transaksi `stock_out` diedit:

- sistem menghitung stok tersedia efektif
- jika item berubah, stok item lama dikembalikan lalu item baru dikurangi
- jika quantity berubah, selisih stok disesuaikan

Saat transaksi `stock_out` dihapus:

- stok item dikembalikan

### 7.3 Kelebihan Desain Backend Saat Ini

- sederhana dan mudah dipahami
- cocok untuk admin panel internal
- cepat dikembangkan dengan Filament
- laporan dapat dibuat langsung dari data transaksi

### 7.4 Kekurangan Desain Backend Saat Ini

- logika stok tersebar di class page create/edit
- belum dipusatkan ke service seperti `InventoryService`
- belum terlihat penggunaan `DB::transaction`
- belum ada automated test untuk skenario kritis

### 7.5 Rancangan Backend yang Lebih Ideal

Jika sistem dikembangkan lebih lanjut, rancangan backend yang disarankan:

```text
Controller / Filament Page
    -> InventoryService
        -> StockTransactionService
            -> Repository / Model
                -> Database
```

Keuntungan pendekatan ini:

- logika stok lebih terpusat
- lebih mudah diuji
- lebih aman untuk pengembangan berikutnya

## 8. Rancangan Frontend

### 8.1 Pendekatan Frontend

Frontend yang diterapkan adalah:

- admin panel berbasis Filament
- server-rendered UI
- komponen form dan tabel reusable
- visualisasi melalui widget chart Filament

Frontend ini sangat cocok untuk sistem administrasi internal, karena:

- cepat dibuat
- konsisten
- minim JavaScript custom
- fokus pada produktivitas admin

### 8.2 Rancangan Navigasi

Menu utama rancangan frontend:

1. Dashboard
2. Kategori Barang
3. Data Barang
4. Barang Masuk
5. Barang Keluar
6. Monitoring Stok
7. Laporan

### 8.3 Rancangan Halaman

#### Halaman Dashboard

Isi halaman:

- kartu statistik utama
- chart pergerakan stok
- chart distribusi status stok
- chart barang paling sering keluar
- tabel barang
- tabel stok menipis

Tujuan:

- memberi gambaran kondisi inventory secara cepat

#### Halaman Kategori

Isi halaman:

- tabel kategori
- form tambah kategori
- edit dan view kategori

#### Halaman Data Barang

Isi halaman:

- tabel barang dengan foto
- form barang
- detail barang
- filter kategori

#### Halaman Barang Masuk

Isi halaman:

- tabel transaksi masuk
- filter periode
- form transaksi masuk

#### Halaman Barang Keluar

Isi halaman:

- tabel transaksi keluar
- filter periode
- form transaksi keluar
- helper stok tersedia

#### Halaman Monitoring Stok

Isi halaman:

- tabel stok
- filter kategori
- filter status aman, menipis, habis

#### Halaman Laporan

Isi halaman:

- form filter laporan
- preview tabel laporan
- tombol download PDF

### 8.4 Rancangan Tampilan

Tema admin yang diterapkan memiliki ciri:

- font `Poppins`
- topbar gradient gelap
- sidebar gradient gelap
- warna aksen teal, emerald, orange
- penyesuaian responsif pada layar kecil

Secara visual, rancangan ini sudah cocok untuk panel admin modern.

### 8.5 Kelebihan Rancangan Frontend Saat Ini

- konsisten
- rapi
- cepat dikembangkan
- fokus pada kebutuhan operasional
- kaya data visual

### 8.6 Keterbatasan Frontend Saat Ini

- belum ada landing page publik
- belum ada frontend khusus mobile workflow
- JavaScript interaktif custom masih minim
- belum ada mode multi-role dengan tampilan berbeda

## 9. Rancangan Dashboard dan Pelaporan

### 9.1 Dashboard

Rancangan dashboard memanfaatkan data berikut:

- jumlah kategori
- jumlah barang
- jumlah transaksi masuk
- jumlah transaksi keluar
- total stok
- total stok minimum
- jumlah barang aman
- jumlah barang menipis
- jumlah barang habis
- total barang masuk bulan ini
- total barang keluar bulan ini

### 9.2 Jenis Grafik

Grafik yang diterapkan:

- line chart untuk tren 7 hari
- doughnut chart untuk distribusi status stok
- bar chart untuk pergerakan bulanan
- bar chart untuk top item keluar

### 9.3 Rancangan Laporan

Jenis laporan:

1. Laporan Stok Barang
2. Laporan Barang Masuk
3. Laporan Barang Keluar
4. Laporan Stok Minimum

Parameter laporan:

- report type
- start date
- end date
- category

Output laporan:

- preview HTML di panel
- PDF siap unduh

## 10. Rancangan Keamanan dan Operasional

### 10.1 Keamanan Dasar

Keamanan yang sudah ada:

- autentikasi login admin
- CSRF protection dari Laravel
- session dikelola framework
- route admin berada di balik middleware autentikasi

### 10.2 Hal yang Disarankan untuk Penguatan

1. Tambahkan role dan permission.
2. Tambahkan audit log untuk perubahan data penting.
3. Gunakan transaksi database pada proses stok.
4. Tambahkan validasi lebih rinci pada upload file.
5. Batasi akses laporan atau ekspor ke role tertentu.

### 10.3 Operasional Sistem

Konfigurasi penting yang terlihat:

- database memakai MySQL
- session disimpan di database
- cache disimpan di database
- queue disimpan di database
- file upload barang memakai disk `public`

Karena `image_path` menggunakan disk `public`, maka sistem memerlukan:

```bash
php artisan storage:link
```

agar file dapat diakses dari browser.

## 11. Cara Membuat Project Ini dari Nol

Bagian ini menjelaskan langkah implementasi sistem yang setara dengan project saat ini.

### 11.1 Persiapan

Siapkan software berikut:

- PHP 8.2+
- Composer
- Node.js + npm
- MySQL
- Git

### 11.2 Membuat Project Laravel

```bash
composer create-project laravel/laravel hotel
cd hotel
```

### 11.3 Install Dependency Utama

```bash
composer require filament/filament
composer require barryvdh/laravel-dompdf
composer require filament/spatie-laravel-media-library-plugin
composer require finity-labs/fin-avatar
composer require jeffgreco13/filament-breezy
npm install
npm install tailwindcss @tailwindcss/vite vite laravel-vite-plugin axios concurrently
```

Catatan:

- beberapa package tambahan pada repo digunakan untuk melengkapi pengalaman admin panel
- jika implementasi ingin lebih sederhana, package opsional dapat dikurangi

### 11.4 Konfigurasi Environment

Buat `.env` dan isi koneksi database:

```env
APP_NAME="Sistem Inventory Barang Tahuna Beach Hotel & Resort"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=local
```

Lalu jalankan:

```bash
php artisan key:generate
```

### 11.5 Membuat Database

Buat database MySQL bernama `hotel`, lalu jalankan migration:

```bash
php artisan migrate
```

### 11.6 Membuat Model dan Migration

Buat model dan migration utama:

```bash
php artisan make:model Category -m
php artisan make:model Item -m
php artisan make:model StockIn -m
php artisan make:model StockOut -m
```

Isi migration sesuai rancangan:

#### Migration `categories`

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->timestamps();
});
```

#### Migration `items`

```php
Schema::create('items', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->string('unit');
    $table->unsignedInteger('stock')->default(0);
    $table->unsignedInteger('minimum_stock')->default(0);
    $table->string('storage_location')->nullable();
    $table->text('description')->nullable();
    $table->string('image_path')->nullable();
    $table->timestamps();
});
```

#### Migration `stock_ins`

```php
Schema::create('stock_ins', function (Blueprint $table) {
    $table->id();
    $table->foreignId('item_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->date('date');
    $table->unsignedInteger('quantity');
    $table->text('note')->nullable();
    $table->foreignId('created_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
    $table->timestamps();
});
```

#### Migration `stock_outs`

```php
Schema::create('stock_outs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('item_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->date('date');
    $table->unsignedInteger('quantity');
    $table->string('destination')->nullable();
    $table->text('note')->nullable();
    $table->foreignId('created_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
    $table->timestamps();
});
```

### 11.7 Membuat Relasi Model

Contoh relasi pada `Item`:

```php
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

public function stockIns(): HasMany
{
    return $this->hasMany(StockIn::class);
}

public function stockOuts(): HasMany
{
    return $this->hasMany(StockOut::class);
}
```

Contoh relasi pada `StockIn` dan `StockOut`:

```php
public function item(): BelongsTo
{
    return $this->belongsTo(Item::class);
}

public function createdBy(): BelongsTo
{
    return $this->belongsTo(User::class, 'created_by');
}
```

### 11.8 Membuat Admin Panel Filament

Install panel Filament sesuai versi yang digunakan, lalu buat panel admin. Setelah itu:

- set path panel ke `/admin`
- aktifkan login
- daftarkan resource
- daftarkan page dan widget
- daftarkan theme Vite custom

Contoh konfigurasi inti:

```php
return $panel
    ->default()
    ->id('admin')
    ->path('admin')
    ->login()
    ->viteTheme('resources/css/filament/admin/theme.css')
    ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
    ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
    ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets');
```

### 11.9 Membuat Resource CRUD

Buat resource untuk:

```bash
php artisan make:filament-resource Category
php artisan make:filament-resource Item
php artisan make:filament-resource StockIn
php artisan make:filament-resource StockOut
```

Kemudian sesuaikan:

- form kategori
- form barang
- form transaksi masuk
- form transaksi keluar
- table list untuk masing-masing resource

### 11.10 Membuat Form Barang

Komponen yang diperlukan:

- nama barang
- kategori
- satuan
- lokasi simpan
- foto barang
- keterangan
- stok awal
- stok minimum

Gunakan komponen Filament seperti:

- `TextInput`
- `Select`
- `Textarea`
- `FileUpload`

### 11.11 Membuat Logika Stok

Logika stok dapat dibuat pada page create dan edit resource.

#### Saat membuat barang masuk

```php
protected function afterCreate(): void
{
    $item = Item::query()->find($this->record->item_id);

    if ($item) {
        $item->increment('stock', $this->record->quantity);
    }
}
```

#### Saat membuat barang keluar

```php
protected function mutateFormDataBeforeCreate(array $data): array
{
    $item = Item::query()->find($data['item_id']);

    if (($data['quantity'] ?? 0) > $item->stock) {
        $this->halt();
    }

    $data['created_by'] = auth()->id();

    return $data;
}
```

```php
protected function afterCreate(): void
{
    $item = Item::query()->find($this->record->item_id);

    if ($item) {
        $item->decrement('stock', $this->record->quantity);
    }
}
```

Untuk versi yang lebih baik, gunakan service dan transaction:

```php
DB::transaction(function () use ($data) {
    $record = StockOut::create($data);
    $record->item()->lockForUpdate()->first()->decrement('stock', $record->quantity);
});
```

### 11.12 Membuat Monitoring Stok

Buat page Filament dengan tabel yang membaca `items`, lalu hitung status:

- `Habis` jika `stock = 0`
- `Menipis` jika `stock <= minimum_stock`
- `Aman` jika `stock > minimum_stock`

Tambahkan filter kategori dan filter status agar admin lebih mudah memantau.

### 11.13 Membuat Dashboard

Buat widget berikut:

- stats overview
- line chart barang masuk dan keluar
- doughnut chart status stok
- bar chart pergerakan bulanan
- bar chart top item keluar
- tabel barang
- tabel stok menipis

Widget dapat dibuat dengan command Filament sesuai jenis widget yang diinginkan.

### 11.14 Membuat Laporan PDF

Langkahnya:

1. Buat page Filament `Reports`.
2. Buat form filter laporan.
3. Bangun query berdasarkan jenis laporan.
4. Tampilkan preview melalui Blade view.
5. Gunakan DomPDF untuk generate file PDF.

Contoh inti:

```php
$pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');

return response()->streamDownload(
    fn () => print($pdf->output()),
    $filename,
);
```

### 11.15 Membuat Tema Frontend Admin

Buat file:

`resources/css/filament/admin/theme.css`

Lalu isi dengan:

- import theme Filament
- font custom
- pengaturan warna topbar
- pengaturan warna sidebar
- responsivitas dasar

Daftarkan juga file theme di `vite.config.js`.

### 11.16 Menyiapkan Asset Frontend

Contoh `vite.config.js`:

```js
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/admin/theme.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

Jalankan:

```bash
npm run dev
```

atau untuk production:

```bash
npm run build
```

### 11.17 Menyiapkan Storage Foto

Karena foto barang menggunakan disk `public`, jalankan:

```bash
php artisan storage:link
```

### 11.18 Membuat Seeder Admin

Seeder admin diperlukan agar sistem bisa langsung dipakai:

```php
User::factory()->create([
    'name' => 'Admin Gudang',
    'email' => 'admin@inventory.test',
    'password' => 'password',
]);
```

Jalankan:

```bash
php artisan db:seed
```

### 11.19 Menjalankan Project

Untuk development:

```bash
composer run dev
```

Command ini pada project akan menjalankan:

- `php artisan serve`
- `php artisan queue:listen`
- `php artisan pail`
- `npm run dev`

### 11.20 Testing yang Disarankan

Skenario test penting:

1. tambah barang masuk menambah stok
2. edit barang masuk menyesuaikan stok
3. hapus barang masuk mengurangi stok
4. tambah barang keluar mengurangi stok
5. barang keluar tidak boleh melebihi stok
6. edit barang keluar menyesuaikan stok
7. hapus barang keluar mengembalikan stok
8. laporan menampilkan data sesuai filter

Contoh command:

```bash
php artisan test
```

## 12. Rancangan Deployment

### 12.1 Kebutuhan Server

Server minimal:

- Linux atau Windows Server
- PHP 8.2+
- MySQL
- Composer
- Node.js untuk build awal
- web server Apache atau Nginx

### 12.2 Langkah Deployment Ringkas

1. Clone project ke server.
2. Jalankan `composer install`.
3. Jalankan `npm install`.
4. Salin `.env` dan isi konfigurasi production.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate --force`.
7. Jalankan `php artisan storage:link`.
8. Jalankan `npm run build`.
9. Atur web server ke folder `public`.
10. Jalankan queue worker jika diperlukan.

## 13. Evaluasi Sistem

### 13.1 Kelebihan Sistem

- struktur project rapi
- CRUD master dan transaksi sudah lengkap
- stok diperbarui otomatis
- dashboard cukup informatif
- laporan PDF sudah tersedia
- tampilan admin modern

### 13.2 Kekurangan Sistem

- belum ada role management detail
- belum ada service layer untuk logika stok
- belum ada transaction handling yang eksplisit
- belum ada test otomatis yang terlihat
- belum ada frontend publik

### 13.3 Saran Pengembangan

1. Tambahkan role seperti admin gudang, supervisor, dan manager.
2. Pindahkan logika stok ke service khusus.
3. Gunakan transaksi database dan locking.
4. Tambahkan notifikasi stok minimum.
5. Tambahkan export Excel.
6. Tambahkan audit trail perubahan data.
7. Tambahkan pembelian atau permintaan barang bila sistem diperluas.

## 14. Kesimpulan

Project ini merupakan sistem inventory internal hotel yang dibangun dengan pendekatan modern menggunakan Laravel, Filament, dan MySQL. Dari sisi implementasi, sistem sudah mampu menangani proses inti inventori:

- pengelolaan master data
- transaksi barang masuk
- transaksi barang keluar
- monitoring stok
- dashboard analitik
- laporan PDF

Dari sisi rancangan sistem, struktur aplikasi sudah cukup baik untuk kebutuhan operasional skala kecil hingga menengah. Backend memanfaatkan Eloquent dan Filament secara efektif, sedangkan frontend admin memanfaatkan komponen panel yang konsisten dan cepat dikembangkan.

Jika dikembangkan lebih lanjut, fokus utama yang paling penting adalah:

- penguatan konsistensi stok
- pemisahan service layer
- penambahan testing
- peningkatan keamanan dan audit

Dengan perbaikan tersebut, sistem ini dapat berkembang dari panel admin inventory sederhana menjadi sistem logistik internal hotel yang lebih matang dan siap dipakai dalam operasional jangka panjang.

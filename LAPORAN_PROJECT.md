# Laporan Project

## Ringkasan Project

Project ini adalah aplikasi **Sistem Inventory Barang Tahuna Beach Hotel & Resort** yang dibangun dengan **Laravel 12**, **PHP 8.2**, dan **Filament 4**. Fokus utamanya adalah pengelolaan stok barang hotel melalui panel admin, meliputi data kategori, data barang, transaksi barang masuk, transaksi barang keluar, monitoring stok, dan pembuatan laporan PDF.

Secara implementasi, project ini lebih tepat dikategorikan sebagai **aplikasi admin inventory berbasis web** daripada aplikasi website publik. Hal ini terlihat dari route utama `/` yang langsung mengarahkan pengguna ke `/admin`.

## Backend dan Database

### Arsitektur Backend

Backend menggunakan pola standar Laravel dengan komponen utama berikut:

- **Model Eloquent**: `Category`, `Item`, `StockIn`, `StockOut`, dan `User`
- **Migrasi database** untuk membentuk struktur tabel
- **Filament Resource dan Page** sebagai lapisan aplikasi admin
- **DomPDF** untuk generate laporan dalam format PDF

Logika inti bisnis inventory berada di layer resource/page Filament, khususnya saat transaksi barang masuk dan barang keluar disimpan atau diubah.

### Database yang Digunakan

Berdasarkan file `.env`, koneksi utama yang dikonfigurasi adalah:

- `DB_CONNECTION=mysql`
- `DB_DATABASE=hotel`

Artinya, lingkungan aktif project ini dirancang menggunakan **MySQL**. Di dalam repo juga terdapat `database/database.sqlite`, tetapi itu tampak sebagai artefak bawaan Laravel, bukan database utama yang digunakan konfigurasi saat ini.

### Tabel Utama Database

#### 1. `categories`
Tabel ini menyimpan kategori barang.

Kolom utama:
- `id`
- `name`
- `description`
- `created_at`
- `updated_at`

Fungsinya adalah mengelompokkan barang agar lebih mudah difilter dan dilaporkan.

#### 2. `items`
Tabel ini merupakan master data barang.

Kolom utama:
- `id`
- `name` (unik)
- `category_id`
- `unit`
- `stock`
- `minimum_stock`
- `storage_location`
- `description`
- `image_path`
- `created_at`
- `updated_at`

Tabel ini menjadi pusat perhitungan stok saat ini. Nilai stok aktif tidak dihitung on-the-fly dari histori transaksi, tetapi disimpan langsung pada kolom `stock`.

#### 3. `stock_ins`
Tabel ini menyimpan histori barang masuk.

Kolom utama:
- `id`
- `item_id`
- `date`
- `quantity`
- `note`
- `created_by`
- `created_at`
- `updated_at`

Saat transaksi barang masuk dibuat, sistem akan menambahkan nilai `quantity` ke `items.stock`.

#### 4. `stock_outs`
Tabel ini menyimpan histori barang keluar.

Kolom utama:
- `id`
- `item_id`
- `date`
- `quantity`
- `destination`
- `note`
- `created_by`
- `created_at`
- `updated_at`

Saat transaksi barang keluar dibuat, sistem akan mengurangi nilai `quantity` dari `items.stock`.

#### 5. `users`
Tabel ini menyimpan akun admin yang digunakan untuk login ke panel Filament.

Selain itu ada relasi `created_by` pada transaksi masuk dan keluar, sehingga histori transaksi dapat ditelusuri ke pengguna yang membuatnya.

### Tabel Infrastruktur Laravel

Selain tabel bisnis, project ini juga memakai tabel infrastruktur bawaan Laravel:

- `sessions` karena `SESSION_DRIVER=database`
- `cache` dan `cache_locks` karena `CACHE_STORE=database`
- `jobs`, `job_batches`, dan `failed_jobs` karena `QUEUE_CONNECTION=database`
- `password_reset_tokens`

Ini menunjukkan database tidak hanya dipakai untuk data bisnis, tetapi juga untuk sesi login, cache, dan antrian job.

### Relasi Antar Tabel

Relasi utama pada database:

- Satu **kategori** memiliki banyak **barang**
- Satu **barang** milik satu **kategori**
- Satu **barang** memiliki banyak **barang masuk**
- Satu **barang** memiliki banyak **barang keluar**
- Satu **user** dapat membuat banyak transaksi masuk dan keluar

Secara konseptual, relasi ini sudah tepat untuk sistem inventory skala kecil sampai menengah.

### Logika Bisnis Stok

Implementasi stok pada project ini cukup jelas:

- `CreateStockIn` akan menambah `items.stock`
- `EditStockIn` akan menyesuaikan stok jika item atau quantity diubah
- `Delete` pada data barang masuk akan mengurangi stok kembali
- `CreateStockOut` akan mengurangi `items.stock`
- `EditStockOut` akan menyesuaikan stok jika item atau quantity diubah
- `Delete` pada data barang keluar akan mengembalikan stok

Kelebihan pendekatan ini adalah stok dapat dibaca cepat dari tabel `items` tanpa harus menjumlahkan seluruh histori transaksi setiap kali halaman dibuka.

Namun ada catatan teknis penting:

- Logika stok masih berada di level page/resource Filament, belum dipusatkan ke service atau observer
- Belum terlihat penggunaan transaksi database (`DB::transaction`) untuk menjamin sinkronisasi penuh antara penyimpanan histori transaksi dan update stok
- Belum ada trigger database; seluruh konsistensi stok bergantung pada alur aplikasi

### Validasi Data

Validasi yang sudah terlihat:

- Nama barang harus unik
- Quantity transaksi minimal `1`
- Barang keluar tidak boleh melebihi stok tersedia
- Barang keluar menampilkan helper text stok tersedia pada form

Ini sudah cukup baik untuk mencegah kesalahan input dasar pada operasional gudang.

### Fitur Reporting

Halaman `Reports` menyediakan beberapa jenis laporan:

- Laporan stok barang
- Laporan barang masuk
- Laporan barang keluar
- Laporan stok minimum

Filter yang tersedia:

- jenis laporan
- tanggal awal
- tanggal akhir
- kategori

Output laporan dapat dipreview di halaman admin dan diunduh dalam format PDF. Dari sisi backend/database, ini berarti data transaksi dan master barang sudah dimanfaatkan untuk kebutuhan operasional sekaligus dokumentasi.

### Penilaian Backend dan Database

Kelebihan:

- Struktur data inti sederhana dan mudah dipahami
- Relasi antar entitas sesuai kebutuhan inventory
- Stok aktif dapat dibaca cepat dari tabel `items`
- Sudah ada histori barang masuk dan barang keluar
- Sudah ada dukungan laporan dan monitoring

Kekurangan / peluang pengembangan:

- Konsistensi stok masih bergantung pada logika aplikasi, belum diperkuat transaksi database
- Belum terlihat layer service terpisah untuk domain inventory
- Belum ada audit trail yang lebih rinci selain `created_by`
- Belum terlihat test otomatis untuk logika stok

## Frontend

### Karakter Frontend Project

Frontend project ini berbasis **server-rendered admin panel**, bukan frontend SPA seperti React atau Vue. UI utama dibangun menggunakan:

- **Filament 4**
- **Blade**
- **Livewire** (secara implisit melalui Filament)
- **Tailwind CSS 4**
- **Vite**

JavaScript kustom hampir tidak digunakan. File `resources/js/app.js` hanya memanggil bootstrap Axios dasar.

### Struktur Antarmuka

Semua antarmuka utama berada di bawah route `/admin`, dengan modul:

- Dashboard
- Kategori Barang
- Data Barang
- Barang Masuk
- Barang Keluar
- Monitoring Stok
- Laporan

Artinya frontend berfokus penuh pada kebutuhan admin internal.

### Dashboard

Dashboard merupakan area frontend paling informatif pada project ini. Widget yang tersedia meliputi:

- ringkasan statistik kategori, barang, stok, transaksi masuk, transaksi keluar
- akumulasi stok minimum
- stok aman, menipis, dan habis
- grafik tren barang masuk dan keluar 7 hari terakhir
- grafik distribusi status stok
- grafik pergerakan stok bulanan
- grafik top 5 barang paling sering keluar
- tabel daftar barang
- tabel barang stok menipis

Dari sisi UX, dashboard ini sudah memberi gambaran operasional gudang secara cepat.

### Form dan Tabel Admin

Frontend admin memanfaatkan komponen Filament untuk:

- form input kategori
- form input barang dengan upload foto
- form transaksi barang masuk
- form transaksi barang keluar
- tabel data dengan sorting, searching, filtering, badge status, dan preview data

Komponen seperti `Select`, `TextInput`, `DatePicker`, `Textarea`, `FileUpload`, `ImageColumn`, dan `TextColumn` dipakai secara konsisten. Ini membuat tampilan relatif rapi dan cepat dikembangkan.

### Monitoring dan Visualisasi

Halaman `Monitoring Stock` memberi tabel status stok dengan tiga status utama:

- Aman
- Menipis
- Habis

Badge warna digunakan untuk memudahkan identifikasi kondisi stok. Pendekatan ini efektif untuk kebutuhan admin gudang yang perlu mengambil keputusan cepat.

### Laporan di Frontend

Halaman laporan memiliki dua fungsi frontend:

- filter interaktif untuk memilih jenis laporan dan periode
- preview tabel laporan sebelum diunduh

Ini memberi pengalaman pengguna yang cukup baik karena admin dapat memeriksa data terlebih dahulu sebelum mencetak PDF.

### Styling dan Tema

Project memiliki kustomisasi tema Filament melalui `resources/css/filament/admin/theme.css` dengan ciri:

- font `Poppins`
- topbar dan sidebar bergaya gradien gelap
- warna aksen teal, emerald, orange, dan slate
- penyesuaian tampilan untuk mobile

Secara visual, tampilan admin sudah lebih personal dibanding theme default Filament. Identitas hotel juga diperkuat dengan logo brand pada panel admin.

### Aset dan Build Frontend

Pipeline frontend menggunakan:

- `vite`
- `laravel-vite-plugin`
- `tailwindcss`
- `@tailwindcss/vite`

Input asset utama:

- `resources/css/app.css`
- `resources/js/app.js`
- `resources/css/filament/admin/theme.css`

Ini menunjukkan frontend modern sudah disiapkan, walaupun penggunaan JavaScript custom masih minimal.

### Penilaian Frontend

Kelebihan:

- Antarmuka admin sudah lengkap untuk kebutuhan inventory
- Dashboard informatif dan kaya visualisasi
- Form dan tabel konsisten berkat Filament
- Ada custom theme sehingga tampilan tidak sepenuhnya standar
- Sudah mendukung preview laporan dan export PDF

Kekurangan / peluang pengembangan:

- Tidak ada frontend publik atau landing page khusus, karena root hanya redirect ke admin
- Interaktivitas custom JavaScript masih sangat minim
- UX mobile kemungkinan cukup baik untuk panel admin, tetapi belum terlihat ada optimasi khusus untuk alur kerja gudang di perangkat kecil
- Belum ada pemisahan frontend publik dan frontend internal

## Kesimpulan

Secara keseluruhan, project ini adalah **sistem inventory internal hotel** yang sudah memiliki fondasi backend/database dan frontend admin yang cukup baik untuk operasional harian.

Dari sisi **backend/database**, struktur tabel inti sudah tepat, relasi sudah sesuai, dan logika stok berjalan melalui transaksi barang masuk dan keluar. Sistem juga sudah mendukung monitoring dan laporan. Area yang paling layak ditingkatkan adalah penguatan konsistensi data melalui service layer, transaction handling, dan automated testing.

Dari sisi **frontend**, project ini kuat pada panel admin: dashboard informatif, CRUD lengkap, visualisasi data, serta export laporan. Namun project ini belum memiliki frontend publik dan masih sangat bergantung pada komponen bawaan Filament untuk interaksi.

## Rekomendasi Singkat

1. Tambahkan service khusus inventory agar logika update stok tidak tersebar di page/resource.
2. Gunakan transaksi database saat menyimpan histori transaksi dan mengubah stok.
3. Tambahkan automated test untuk skenario stok masuk, stok keluar, edit transaksi, dan delete transaksi.
4. Jika dibutuhkan untuk presentasi atau user non-admin, buat frontend publik atau landing page terpisah.
5. Pertimbangkan audit log yang lebih detail untuk perubahan data penting.

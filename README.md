### Perpustakaan Digital

Aplikasi web manajemen perpustakaan digital berbasis **Laravel**, dengan tampilan responsif menggunakan **Bootstrap 5** dan **Bootstrap Icons**.

---

## Fitur Utama

- **Manajemen Buku**
  - Menambah, melihat, mengubah, dan menghapus data buku
  - Mengelola ISBN, penerbit, penulis, tahun terbit, sinopsis, sampul, dan stok

- **Manajemen Kategori**
  - Mendukung relasi **many-to-many** antara buku dan kategori
  - Menghapus relasi kategori melalui tabel pivot `book_category`
  - Menghapus buku secara otomatis jika tidak lagi memiliki kategori

- **Tampilan Daftar yang Ringkas**
  - Menampilkan satu kategori utama
  - Menampilkan kategori tambahan dengan format `+X`
  - Menghindari tabel yang terlalu lebar dan sulit dibaca

- **Pencarian dan Filter**
  - Berdasarkan judul
  - Berdasarkan penulis
  - Berdasarkan ISBN
  - Berdasarkan kategori
  - Berdasarkan ketersediaan stok

- **Autentikasi dan Dashboard**
  - Login dan logout
  - Register, jika diaktifkan
  - Proteksi rute menggunakan middleware
  - Ringkasan buku, kategori, dan aktivitas sistem

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel, PHP, Eloquent ORM |
| Template | Blade |
| Database | MySQL, MariaDB, atau SQLite |
| Frontend | Bootstrap 5, Bootstrap Icons, JavaScript |
| Environment | Laragon, Composer, Node.js, NPM |

---

## Struktur Direktori

```text
app/
├── Http/Controllers/     # Controller aplikasi
└── Models/               # Model Eloquent

database/
├── migrations/           # Struktur tabel
└── seeders/              # Data awal

resources/
└── views/                # Template Blade

routes/
└── web.php               # Rute dan middleware

public/                   # Aset publik dan file unggahan
storage/                  # Penyimpanan file aplikasi
```

---

## Panduan Instalasi

```bash
# Ambil source code
git clone <url-repository>

# Masuk ke direktori proyek
cd <nama-folder-proyek>

# Pasang dependensi PHP
composer install

# Pasang dependensi frontend
npm install

# Buat file konfigurasi
cp .env.example .env
```

### Pada Windows

```cmd
copy .env.example .env
```

### Konfigurasi Proyek

```bash
# Generate application key
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_DATABASE=perpustakaan_digital
DB_USERNAME=root
DB_PASSWORD=
```

### Siapkan Database

```bash
php artisan migrate
```

Untuk membuat tabel sekaligus mengisi data awal:

```bash
php artisan migrate --seed
```

### Hubungkan Penyimpanan

```bash
php artisan storage:link
```

### Jalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Buka aplikasi melalui alamat yang ditampilkan, biasanya:

```text
http://127.0.0.1:8000
```

Untuk produksi atau *build* aset:

```bash
npm run build
```

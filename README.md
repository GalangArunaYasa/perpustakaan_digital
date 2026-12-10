# Perpustakaan Digital

Aplikasi web manajemen perpustakaan digital berbasis **Laravel** dengan antarmuka responsif menggunakan **Bootstrap 5** dan **Bootstrap Icons**, dirancang untuk mengelola katalog buku, kategori berelasi *many-to-many*, alur sirkulasi/peminjaman, serta hak akses pengguna secara terstruktur.

---

## Fitur Utama

- **Manajemen Buku:** Tambah, lihat detail (`show`), ubah, dan hapus data buku lengkap dengan informasi ISBN, penerbit, penulis, tahun terbit, sinopsis/deskripsi, sampul buku, serta pengelolaan stok tersedia dan total stok.
- **Manajemen Kategori (Relasi Many-to-Many):** Mengelola kategori buku melalui tabel pivot (`book_category` / pivot relasi `belongsToMany`). Saat sebuah kategori dihapus:
  - Relasi kategori dilepas dari tabel pivot tanpa langsung menghapus buku yang masih memiliki kategori lain.
  - Buku hanya ikut dihapus jika sudah tidak memiliki kategori tersisa sama sekali.
- **Tampilan Tabel Ringkas:** Menampilkan satu kategori utama beserta indikator jumlah kategori tambahan (`+X`) pada tabel daftar buku agar tetap rapi, sementara daftar kategori lengkap dapat dilihat pada halaman detail buku (`show`).
- **Pencarian & Filter Katalog:** Mempermudah pencarian buku berdasarkan judul, penulis, ISBN, atau filter berdasarkan kategori dan ketersediaan stok.
- **Autentikasi & Dashboard Admin:** Sistem *login*, *register* (bila diaktifkan), *logout*, proteksi *middleware* rute, serta *dashboard* ringkasan data buku, kategori, dan aktivitas sistem.

---

## Teknologi yang Digunakan

- **Backend:** Laravel, PHP, Eloquent ORM, Blade Template
- **Database:** MySQL / MariaDB (atau SQLite untuk pengembangan lokal)
- **Frontend:** Bootstrap 5, Bootstrap Icons, JavaScript
- **Local Environment & Tooling:** Laragon, Composer, Node.js & NPM

---

## Struktur Proyek (Ringkas)

```text
├── app/
│   ├── Http/Controllers/     # Controller (BookController, CategoryController, DashboardController, dll.)
│   └── Models/               # Model Eloquent (Book, Category, User, dll.)
├── database/
│   ├── migrations/           # Skema tabel books, categories, tabel pivot, dll.
│   └── seeders/              # Data awal (admin, kategori, contoh buku)
├── resources/
│   └── views/                # Layout utama, komponen UI, dan halaman Blade
├── routes/
│   └── web.php               # Definisi rute aplikasi dan middleware autentikasi
└── public/                   # Aset publik, unggahan sampul, dan entry point web

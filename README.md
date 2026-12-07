# Perpustakaan Digital

Aplikasi web manajemen perpustakaan digital berbasis **Laravel** dengan antarmuka responsif menggunakan **Bootstrap 5** dan **Bootstrap Icons**.

## Fitur Utama

* **Manajemen Buku:** Tambah, lihat detail (`show`), ubah, dan hapus data buku lengkap dengan informasi ISBN, penerbit, penulis, tahun terbit, serta stok tersedia/total.
* **Manajemen Kategori (Relasi Many-to-Many):** Mengelola kategori buku melalui tabel pivot. Saat sebuah kategori dihapus:
  * Relasi kategori dilepas dari tabel pivot tanpa langsung menghapus buku yang masih punya kategori lain.
  * Buku hanya ikut dihapus jika sudah tidak memiliki kategori tersisa sama sekali.
* **Tampilan Tabel Ringkas:** Menampilkan satu kategori utama beserta indikator jumlah kategori tambahan (`+X`) pada tabel daftar buku agar tetap rapi, sementara daftar kategori lengkap dapat dilihat pada halaman detail buku.
* **Autentikasi & Dashboard Admin:** Pengelolaan akses dan halaman administrasi.

## Teknologi yang Digunakan

* **Framework Backend:** Laravel (PHP)
* **Database:** MySQL / MariaDB (atau SQLite)
* **Frontend:** Blade Template, Bootstrap 5, Bootstrap Icons
* **Local Environment:** Laragon / Composer / Node.js

## Panduan Instalasi

1. **Clone repository**
   ```bash
   git clone <url-repository-kamu>
   cd <nama-folder-proyek>

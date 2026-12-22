# BookSync — Laravel Open Library Integration

## 1. Deskripsi Proyek

BookSync adalah aplikasi berbasis Laravel yang digunakan untuk mengelola data buku melalui fitur CRUD dan integrasi API eksternal Open Library.

Aplikasi ini memungkinkan pengguna menambahkan, melihat, mengubah, dan menghapus data buku serta melakukan sinkronisasi data dari Open Library ke database lokal.

## 2. Teknologi yang Digunakan

- PHP 8.3
- Laravel 10
- MySQL
- Composer
- Open Library Search API
- Postman
- Git dan GitHub

## 3. Fitur Aplikasi

1. Menampilkan daftar buku.
2. Menambahkan data buku.
3. Mengubah data buku.
4. Menghapus data buku.
5. Mengambil data buku dari Open Library API.
6. Mencegah duplikasi berdasarkan external_id.
7. Mencatat aktivitas sinkronisasi.
8. Menerapkan pemeriksaan waktu perubahan data untuk menangani konflik sinkronisasi.

## 4. API Eksternal

BookSync menggunakan Open Library Search API.

Endpoint sumber:

https://openlibrary.org/search.json?q=laravel

Endpoint sinkronisasi lokal:

POST /api/books/sync

Contoh request:

```json
{
  "query": "laravel"
}
```

## 5. Struktur Database

### Tabel books

- id
- external_id
- title
- author_name
- first_publish_year
- synced_at
- sync_log_id
- created_at
- updated_at

### Tabel sync_logs

Digunakan untuk mencatat aktivitas sinkronisasi, termasuk waktu proses, jumlah data yang diambil, jumlah data yang ditambahkan, jumlah data yang diperbarui, dan pesan kesalahan.

## 6. Instalasi

Clone repository:

```bash
git clone https://github.com/fs1872846-ai/book-sync.git
```

Masuk ke direktori:

```bash
cd book-sync
```

Instal dependensi:

```bash
composer install
```

Salin konfigurasi:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Atur koneksi database MySQL pada file `.env`.

Jalankan migrasi:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

## 7. Pengujian API

Pengujian endpoint sinkronisasi dilakukan menggunakan Postman dengan metode POST dan format JSON.

Koleksi pengujian tersedia pada file:

`BookSync_Postman_Collection.json`

## 8. Repository

GitHub:

https://github.com/fs1872846-ai/book-sync

## 9. Pengembang

Proyek ini dibuat sebagai bagian dari tugas integrasi API eksternal dan sinkronisasi data CRUD.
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

## 4. API Eksternal dan Endpoint Sinkronisasi

BookSync menggunakan Open Library Search API sebagai sumber data buku eksternal.

### 4.1 API Open Library

Endpoint sumber:

`https://openlibrary.org/search.json?q=laravel`

API tersebut digunakan untuk mengambil informasi buku berdasarkan kata kunci pencarian.

### 4.2 Endpoint Lokal BookSync

- URL: `http://127.0.0.1:8000/api/books/sync`
- Method: `POST`
- Content-Type: `application/json`

Contoh request:

```json
{
  "query": "laravel"
}
```

Keterangan:
- `query`: kata kunci pencarian buku.
- Tipe data: string.
- Maksimal panjang: 100 karakter.
- Jika tidak dikirim, sistem menggunakan kata kunci `laravel`.

### 4.3 Contoh Respons Berhasil

```json
{
  "success": true,
  "message": "Sinkronisasi buku berhasil dijalankan.",
  "query": "laravel"
}
```

### 4.4 Contoh Respons Validasi Gagal

Jika nilai `query` bukan teks atau melebihi 100 karakter, API mengembalikan HTTP 422 (Unprocessable Entity).

### 4.5 Pengujian

Endpoint diuji menggunakan Postman dengan metode POST dan format JSON. Pengujian validasi juga tersedia melalui Laravel Feature Test pada file `tests/Feature/SyncApiTest.php`.
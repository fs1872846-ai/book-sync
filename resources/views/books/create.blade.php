<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - BookSync</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
        }

        h1 {
            color: #172b4d;
        }

        p {
            color: #718096;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            margin-top: 22px;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Tambah Buku</h1>
        <p>Masukkan informasi buku yang ingin ditambahkan.</p>

        <form action="{{ route('books.store') }}" method="POST">

            @csrf

            <label>ID Open Library</label>
            <input type="text" name="external_id"
                   value="{{ old('external_id') }}"
                   placeholder="Contoh: OL12345W">

            @error('external_id')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Judul Buku</label>
            <input type="text" name="title"
                   value="{{ old('title') }}"
                   placeholder="Masukkan judul buku">

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Nama Penulis</label>
            <input type="text" name="author_name"
                   value="{{ old('author_name') }}"
                   placeholder="Contoh: John Doe, Jane Doe">

            @error('author_name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Tahun Terbit</label>
            <input type="number" name="first_publish_year"
                   value="{{ old('first_publish_year') }}"
                   placeholder="Contoh: 2024">

            @error('first_publish_year')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Buku</button>

        </form>

        <a href="{{ route('books.index') }}" class="back">
            ← Kembali ke Daftar Buku
        </a>

    </div>

</div>

</body>
</html>
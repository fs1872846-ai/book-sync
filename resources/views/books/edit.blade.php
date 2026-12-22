
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - BookSync</title>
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
        }
        h1 { color: #172b4d; }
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
        a {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }
        .error {
            color: red;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Edit Buku</h1>
        <p>Perbarui informasi buku.</p>

        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>ID Open Library</label>
            <input type="text" name="external_id"
                   value="{{ old('external_id', $book->external_id) }}">
            @error('external_id')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Judul Buku</label>
            <input type="text" name="title"
                   value="{{ old('title', $book->title) }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Nama Penulis</label>
            <input type="text" name="author_name"
                   value="{{ old('author_name', implode(', ', $book->author_name ?? [])) }}">
            @error('author_name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Tahun Terbit</label>
            <input type="number" name="first_publish_year"
                   value="{{ old('first_publish_year', $book->first_publish_year) }}">
            @error('first_publish_year')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Perubahan</button>
        </form>

        <a href="{{ route('books.index') }}">← Kembali ke Daftar Buku</a>
    </div>
</div>
</body>
</html>

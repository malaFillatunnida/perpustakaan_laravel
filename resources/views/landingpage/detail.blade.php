<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Landing Page</title>
</head>

<body>
    <div class="container mt-5">
        <h2>{{ $book->judul }}</h2>

        <div class="card p-4">
            <p><strong>Judul :</strong> {{ $book->judul }}</p>
            <p><strong>Kategori :</strong> {{ $book->kategori }}</p>
            <p><strong>Penulis :</strong> {{ $book->penulis }}</p>
            <p><strong>Penerbit :</strong> {{ $book->penerbit }}</p>
            <p><strong>Tahun :</strong> {{ $book->tahun_terbit }}</p>
            <p><strong>Deskripsi :</strong> {{ $book->deskripsi }}</p>

            <a href="/" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</body>

</html>

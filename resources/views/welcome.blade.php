<!DOCTYPE html>
<html>
<head>
    <title>Sistem Perpustakaan</title>
</head>
<body>

<h2>Tambah Buku</h2>

<form method="POST" action="/books">
    @csrf
    <input type="text" name="title" placeholder="Judul" required><br><br>
    <input type="text" name="author" placeholder="Penulis" required><br><br>
    <input type="number" name="year" placeholder="Tahun" required><br><br>
    <input type="number" name="stock" placeholder="Stok" required><br><br>

    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Daftar Buku</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Stok</th>
    </tr>

    @foreach ($books as $book)
    <tr>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author }}</td>
        <td>{{ $book->year }}</td>
        <td>{{ $book->stock }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>

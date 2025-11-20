<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encrypt Data</title>
</head>
<body>
    <h1>Encrypt Data</h1>

    <form action="/encrypt" method="POST">
        @csrf
        <label for="data">Masukkan data untuk dienkripsi:</label>
        <input type="text" id="data" name="data" required>
        <button type="submit">Encrypt</button>
    </form>

    @if (session('encrypted'))
        <p>Data terenkripsi: {{ session('encrypted') }}</p>
    @endif
</body>
</html>

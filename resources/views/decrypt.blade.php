<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decrypt Data</title>
</head>
<body>
    <h1>Decrypt Data</h1>

    <form action="/decrypt" method="POST">
        @csrf
        <label for="encrypted">Masukkan data terenkripsi:</label>
        <input type="text" id="encrypted" name="encrypted" required>
        <button type="submit">Decrypt</button>
    </form>

    @if (session('decrypted'))
        <p>Data asli: {{ session('decrypted') }}</p>
    @elseif (session('error'))
        <p>Error: {{ session('error') }}</p>
    @endif
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <!-- resources/views/register.blade.php -->
    <form action="/siswa/register" method="POST">
        @csrf <!-- Token CSRF untuk keamanan -->

        <label for="name">Nama:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <button type="submit">Daftar Siswa</button>
    </form>
</body>

</html>

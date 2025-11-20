<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar</title>
</head>
<body>
    <h1>Upload Gambar</h1>

    @if (session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('file.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="file">Pilih Gambar:</label>
        <input type="file" name="file" id="file" required>
        <button type="submit">Upload</button>
    </form>

    <h2>Daftar Gambar yang Di-upload</h2>
    @foreach($files as $file)
        <p>
            Nama File: <a href="{{ asset('storage/uploads/' . $file->gambar) }}">{{ $file->gambar }}</a>
            <!-- Tombol untuk menghapus file -->
            <form action="{{ route('file.delete', $file->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </p>
    @endforeach
</body>
</html>

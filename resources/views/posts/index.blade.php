<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Post</title>
</head>
<body>
    <h1>Daftar Post</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Konten</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ \Str::limit($post->content, 50) }}</td>
                    <td>
                        @if ($post->deleted_at)
                            <!-- Jika post sudah dihapus -->
                            <form action="{{ route('posts.restore', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit">Kembalikan</button>
                            </form>
                            <form action="{{ route('posts.forceDelete', $post->id) }}" method="POST" style="display:inline;">
                                @method('DELETE')
                                @csrf
                                <button type="submit" style="color:red;">Hapus Permanen</button>
                            </form>
                        @else
                            <!-- Jika post belum dihapus -->
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @method('DELETE')
                                @csrf
                                <button type="submit" style="color:red;">Hapus</button>
                            </form>
                        @endif
                        <a href="{{ route('posts.show', $post->id) }}">Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

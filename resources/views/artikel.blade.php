<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
</head>
<body>
    <h1>Daftar Artikel</h1>

    {{-- Periksa jika data artikel tersedia --}}
    @if(count($articles) > 0)
        <ul>
            {{-- Looping untuk menampilkan setiap artikel --}}
            @foreach ($articles as $article)
                <li>
                    <strong>{{ $article['title'] }}</strong> - oleh {{ $article['author'] }}
                </li>
            @endforeach
        </ul>
    @else
        <p>Tidak ada artikel untuk ditampilkan.</p>
    @endif
</body>
</html>

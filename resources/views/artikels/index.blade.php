<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Daftar Artikel</h1>

        <!-- Form Pencarian -->
        <form action="{{ url('/artikels') }}" method="GET" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari artikel..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="start_date" class="form-control" placeholder="Dari tanggal" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="end_date" class="form-control" placeholder="Sampai tanggal" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal Terbit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikels as $artikel)
                    <tr>
                        <td>{{ $loop->iteration + ($artikels->currentPage() - 1) * $artikels->perPage() }}</td>
                        <td>{{ $artikel->judul }}</td>
                        <td>{{ $artikel->penulis }}</td>
                        <td>{{ $artikel->tanggal_terbit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada artikel ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Tombol Pagination -->
        <div class="d-flex justify-content-center">
            {{ $artikels->links() }}
        </div>
    </div>
</body>
</html>

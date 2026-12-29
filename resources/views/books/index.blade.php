<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <div class="container py-5">
        <h1 class="mb-4">📚 Daftar Buku</h1>

        <form action="/buku" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul, topik, atau deskripsi...">
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </form>

        @if ($q)
            <p class="text-muted">Hasil pencarian untuk: <strong>{{ $q }}</strong></p>
        @endif

        <div class="row">
            @foreach ($books as $book)
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3">@include('partials.cover', ['book' => $book, 'height' => 220])</div>
                            <span class="badge bg-primary mb-2">{{ $book->category->name }}</span>
                            <h5 class="card-title">{{ $book->title }}</h5>
                            <p class="card-text text-muted">{{ $book->author }}</p>
                            <p class="small text-muted mb-2">👁️ {{ $book->reads_count }} kali dibaca</p>
                            <a href="/buku/{{ $book->id }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
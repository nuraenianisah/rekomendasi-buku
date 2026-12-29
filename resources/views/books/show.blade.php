<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $book->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <div class="container py-5">
        <a href="/buku" class="btn btn-sm btn-outline-secondary mb-4">← Kembali</a>

        @if (session('info'))
            <div class="alert alert-warning">{{ session('info') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-3" style="max-width: 260px;">@include('partials.cover', ['book' => $book, 'height' => 340])</div>

                <span class="badge bg-primary mb-2">{{ $book->category->name }}</span>
                <h2 class="card-title">{{ $book->title }}</h2>
                <p class="text-muted">Penulis: {{ $book->author }}</p>

                <hr>

                <p><strong>Penerbit:</strong> {{ $book->publisher ?? '-' }}</p>
                <p><strong>Tahun:</strong> {{ $book->year ?? '-' }}</p>
                <p><strong>Topik:</strong> {{ $book->topics ?? '-' }}</p>
                <p><strong>Deskripsi:</strong><br>{{ $book->description ?? '-' }}</p>
                <p class="text-muted">👁️ Sudah dibaca <strong>{{ $book->reads_count }}</strong> kali</p>

                @if ($book->link)
                    @auth
                        <a href="/buku/{{ $book->id }}/baca" target="_blank" class="btn btn-primary">📖 Baca Buku</a>
                    @else
                        <a href="/login" class="btn btn-outline-primary">🔒 Login untuk Membaca</a>
                    @endauth
                @else
                    <p class="text-muted">Link buku belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
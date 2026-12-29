@php
    $totalBooks = \App\Models\Book::count();
    $totalCategories = \App\Models\Category::count();
    $latestBooks = \App\Models\Book::with('category')->latest()->take(4)->get();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <section class="py-4 text-white" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
        <div class="container">
            <h2 class="mb-1">Halo, {{ auth()->user()->name }}! 👋</h2>
            <p class="mb-0 opacity-75">
                {{ auth()->user()->role === 'admin' ? 'Kamu masuk sebagai Admin.' : 'Selamat datang di Rekomendasi Buku Mahasiswa.' }}
            </p>
        </div>
    </section>

    <div class="container py-4">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">Total Buku</div>
                    <div class="display-6 fw-bold text-primary">{{ $totalBooks }}</div>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">Kategori</div>
                    <div class="display-6 fw-bold text-success">{{ $totalCategories }}</div>
                </div></div>
            </div>
        </div>

        <h5 class="mb-3">Menu Cepat</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <a href="/rekomendasi" class="card shadow-sm h-100 text-decoration-none text-dark"><div class="card-body">
                    <h6 class="mb-1">✨ Rekomendasi AI</h6>
                    <p class="text-muted small mb-0">Pilih tujuan belajar dan dapatkan urutan buku.</p>
                </div></a>
            </div>
            <div class="col-md-4">
                <a href="/buku" class="card shadow-sm h-100 text-decoration-none text-dark"><div class="card-body">
                    <h6 class="mb-1">📚 Daftar Buku</h6>
                    <p class="text-muted small mb-0">Lihat dan cari semua buku di katalog.</p>
                </div></a>
            </div>
            @if (auth()->user()->role === 'admin')
                <div class="col-md-4">
                    <a href="/admin/books" class="card shadow-sm h-100 text-decoration-none text-dark"><div class="card-body">
                        <h6 class="mb-1">⚙️ Kelola Buku</h6>
                        <p class="text-muted small mb-0">Tambah, edit, dan hapus data buku.</p>
                    </div></a>
                </div>
            @endif
        </div>

        <h5 class="mb-3">Buku Terbaru</h5>
        <div class="row">
            @foreach ($latestBooks as $book)
                <div class="col-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3">@include('partials.cover', ['book' => $book, 'height' => 180])</div>
                            <h6 class="card-title">{{ $book->title }}</h6>
                            <p class="text-muted small mb-2">{{ $book->author }}</p>
                            <a href="/buku/{{ $book->id }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
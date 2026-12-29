<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekomendasi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="mb-2">Temukan Jalur Belajar Bukumu</h1>
            <p class="text-muted">Pilih tujuan dan tingkat kemampuanmu, lalu AI menyusun urutan buku yang sebaiknya kamu baca.</p>
        </div>

        <form action="/rekomendasi" method="POST" class="card shadow-sm mb-5">
            @csrf
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Apa tujuan belajarmu?</label>
                        <select name="goal" class="form-select form-select-lg" required>
                            <option value="">-- Pilih tujuan --</option>
                            @foreach ($goals as $g)
                                <option value="{{ $g }}" {{ $goal === $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tingkat kemampuan</label>
                        <select name="level" class="form-select form-select-lg" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($levels as $l)
                                <option value="{{ $l }}" {{ $level === $l ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">✨ Susun Rekomendasi</button>
                    </div>
                </div>
                @if ($errors->any())
                    <div class="text-danger mt-2">Pilih tujuan dan tingkat kemampuan terlebih dahulu.</div>
                @endif
            </div>
        </form>

        @if ($topic)
            <h4 class="mb-4">Jalur belajar untuk: <em>"{{ $topic }}"</em></h4>

            @if (!empty($error))
                <div class="alert alert-danger">{{ $error }}</div>
            @endif

            @forelse ($results as $book)
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-4 col-md-2">
                                @include('partials.cover', ['book' => $book, 'height' => 170])
                            </div>
                            <div class="col-8 col-md-10">
                                <span class="badge bg-dark me-1">Langkah {{ $book->step }}</span>
                                <span class="badge bg-primary mb-2">{{ $book->category->name }}</span>
                                <h5 class="card-title">{{ $book->title }}</h5>
                                <p class="text-muted mb-2">Penulis: {{ $book->author }}</p>
                                @if (!empty($book->reason))
                                    <div class="alert alert-info py-2 small mb-2">✨ <strong>Kenapa cocok:</strong> {{ $book->reason }}</div>
                                @endif
                                <a href="/buku/{{ $book->id }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                @if ($book->link)
    @auth
        <a href="/buku/{{ $book->id }}/baca" target="_blank" class="btn btn-sm btn-primary">📖 Baca Buku</a>
    @else
        <a href="/login" class="btn btn-sm btn-outline-primary">🔒 Login untuk Membaca</a>
    @endauth
@endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                @if (empty($error))
                    <div class="alert alert-warning">Belum ada buku yang cocok dengan pilihan tersebut.</div>
                @endif
            @endforelse
        @endif
    </div>
</body>
</html>
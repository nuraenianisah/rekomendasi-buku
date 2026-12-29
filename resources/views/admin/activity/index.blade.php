<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aktivitas Baca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>📊 Aktivitas Baca</h1>
            <div class="text-end">
                <div class="text-muted small">Total bacaan</div>
                <div class="fs-2 fw-bold text-primary">{{ $totalReads }}</div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Buku Paling Sering Dibaca</div>
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr><th>#</th><th>Judul</th><th class="text-end">Dibaca</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($topBooks as $book)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $book->title }}</td>
                                    <td class="text-end"><span class="badge bg-primary">{{ $book->reads_count }} kali</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">20 Aktivitas Terakhir</div>
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr><th>Pembaca</th><th>Buku</th><th>Waktu</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($latestReads as $read)
                                <tr>
                                    <td>{{ $read->user->name ?? '-' }}</td>
                                    <td>{{ $read->book->title ?? '-' }}</td>
                                    <td class="small text-muted">{{ $read->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada aktivitas baca.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
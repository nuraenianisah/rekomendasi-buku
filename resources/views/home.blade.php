<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekomendasi Buku Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <section class="py-5 text-center text-white" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
        <div class="container py-5">
            <h1 class="display-5 fw-bold">Temukan Buku yang Cocok untuk Kuliahmu</h1>
            <p class="lead mb-4">Pilih tujuan belajarmu, lalu biarkan AI menyusun urutan buku yang sebaiknya kamu baca.</p>
            <a href="/rekomendasi" class="btn btn-warning btn-lg px-5">✨ Mulai Cari Rekomendasi</a>
        </div>
    </section>

    <div class="container py-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm"><div class="card-body">
                    <h5>Rekomendasi AI</h5>
                    <p class="text-muted mb-0">AI menyusun urutan buku sesuai tujuan dan tingkat kemampuanmu.</p>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm"><div class="card-body">
                    <h5>Katalog Terpusat</h5>
                    <p class="text-muted mb-0">Buku informatika dikumpulkan dalam satu tempat, lengkap dengan tautan sumbernya.</p>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm"><div class="card-body">
                    <h5>Dikelola Admin</h5>
                    <p class="text-muted mb-0">Data buku selalu bisa diperbarui lewat halaman admin.</p>
                </div></div>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted py-4">Rekomendasi Buku Mahasiswa 2026</footer>
</body>
</html>
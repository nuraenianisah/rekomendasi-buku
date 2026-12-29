<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <div class="container py-5">
        <h1 class="mb-4">🏷️ Kelola Kategori</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.store') }}" method="POST" class="card shadow-sm mb-4">
            @csrf
            <div class="card-body">
                <label class="form-label fw-semibold">Tambah kategori baru</label>
                <div class="input-group">
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Jaringan Komputer" required>
                    <button class="btn btn-primary" type="submit">+ Tambah</button>
                </div>
            </div>
        </form>

        <div class="card shadow-sm">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Kategori</th>
                        <th style="width: 120px;">Jumlah Buku</th>
                        <th style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                    <button class="btn btn-sm btn-warning" type="submit">Simpan</button>
                                </form>
                            </td>
                            <td><span class="badge bg-primary">{{ $category->books_count }} buku</span></td>
                            <td>
                                @if ($category->books_count > 0)
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Masih ada buku di kategori ini">Hapus</button>
                                @else
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
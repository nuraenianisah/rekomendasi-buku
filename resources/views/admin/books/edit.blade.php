<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
        @include('partials.navbar')
    <div class="container py-5">
        <a href="{{ route('admin.books.index') }}" class="btn btn-sm btn-outline-secondary mb-4">← Kembali</a>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="mb-4">✏️ Edit Buku</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="author" value="{{ old('author', $book->author) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="year" value="{{ old('year', $book->year) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Topik (pisahkan dengan koma)</label>
                        <input type="text" name="topics" value="{{ old('topics', $book->topics) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Link Buku (opsional)</label>
                        <input type="text" name="link" value="{{ old('link', $book->link) }}" class="form-control">
                    </div>

                    <div class="mb-3">
    <label class="form-label">Gambar Sampul (kosongkan kalau tidak diganti)</label>
    @if ($book->image)
        <div class="mb-2"><img src="{{ asset($book->image) }}" alt="Sampul" style="height: 120px;" class="rounded border"></div>
    @endif
    <input type="file" name="image" accept="image/*" class="form-control">
</div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
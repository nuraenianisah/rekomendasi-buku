<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/rekomendasi">📚 Rekomendasi Buku</a>

        <button class="navbar-toggler" type="button" aria-label="Buka menu"
            onclick="document.getElementById('menuUtama').classList.toggle('show')">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/buku">Daftar Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/rekomendasi">✨ Rekomendasi AI</a></li>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="/admin/books">Kelola Buku</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin/activity">Aktivitas Baca</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin/categories">Kategori</a></li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex gap-2 py-2">
                @auth
                    <a href="/dashboard" class="btn btn-sm btn-outline-primary">Dashboard</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-sm btn-outline-primary">Login</a>
                    <a href="/register" class="btn btn-sm btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
@php
    $colors = [
        'Pemrograman Dasar' => '#0d6efd',
        'Pemrograman Web'   => '#6610f2',
        'Basis Data'        => '#198754',
        'Struktur Data'     => '#fd7e14',
    ];
    $bg = $colors[$book->category->name ?? ''] ?? '#6c757d';
    $h  = $height ?? 220;
@endphp

@if ($book->image)
    <img src="{{ asset($book->image) }}" alt="Sampul {{ $book->title }}" class="w-100 rounded" style="height: {{ $h }}px; object-fit: cover;">
@else
    <div class="rounded d-flex flex-column justify-content-center text-center text-white p-3" style="height: {{ $h }}px; background: {{ $bg }};">
        <div class="small opacity-75">{{ $book->category->name }}</div>
        <div class="fw-bold">{{ $book->title }}</div>
    </div>
@endif
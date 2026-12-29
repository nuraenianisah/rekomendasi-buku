<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $dasar = Category::where('name', 'Pemrograman Dasar')->first();
        $web   = Category::where('name', 'Pemrograman Web')->first();
        $basis = Category::where('name', 'Basis Data')->first();
        $struk = Category::where('name', 'Struktur Data')->first();

        Book::create([
            'category_id' => $dasar->id,
            'title'       => 'Dasar Pemrograman',
            'author'      => 'Penulis Contoh 1',
            'publisher'   => 'Penerbit Contoh',
            'year'        => 2020,
            'topics'      => 'Algoritma, Logika, Variabel',
            'description' => 'Buku pengantar untuk memahami algoritma dan dasar pemrograman.',
        ]);

        Book::create([
            'category_id' => $web->id,
            'title'       => 'Pemrograman Web',
            'author'      => 'Penulis Contoh 2',
            'publisher'   => 'Penerbit Contoh',
            'year'        => 2021,
            'topics'      => 'HTML, CSS, PHP',
            'description' => 'Buku untuk belajar membuat website dari dasar dengan HTML, CSS, dan PHP.',
        ]);

        Book::create([
            'category_id' => $basis->id,
            'title'       => 'Basis Data',
            'author'      => 'Penulis Contoh 3',
            'publisher'   => 'Penerbit Contoh',
            'year'        => 2019,
            'topics'      => 'SQL, Database, ERD',
            'description' => 'Buku pengantar basis data dan SQL untuk pemula.',
        ]);

        Book::create([
            'category_id' => $struk->id,
            'title'       => 'Struktur Data',
            'author'      => 'Penulis Contoh 4',
            'publisher'   => 'Penerbit Contoh',
            'year'        => 2022,
            'topics'      => 'Array, Linked List, Stack, Queue',
            'description' => 'Buku yang membahas struktur data dasar beserta contohnya.',
        ]);
    }
}

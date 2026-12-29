<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RecommendationController extends Controller
{
    public const GOALS = [
        'Membuat website dari nol',
        'Menguasai database dan SQL',
        'Memahami dasar pemrograman dan algoritma',
        'Memahami struktur data',
        'Persiapan menjadi web developer',
    ];

    public const LEVELS = ['Pemula', 'Menengah', 'Lanjut'];

    public function index()
    {
        return view('recommendation.index', [
            'topic'   => null,
            'results' => collect(),
            'error'   => null,
            'goals'   => self::GOALS,
            'levels'  => self::LEVELS,
            'goal'    => null,
            'level'   => null,
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'goal'  => 'required|in:' . implode(',', self::GOALS),
            'level' => 'required|in:' . implode(',', self::LEVELS),
        ]);

        $goal  = $request->input('goal');
        $level = $request->input('level');
        $topic = $goal . ' (tingkat ' . $level . ')';
        $books = Book::with('category')->get();

        $list = $books->map(fn($b) => $b->id . '|' . $b->title . '|' . $b->category->name . '|' . $b->topics)->implode("\n");

        $prompt = "Kamu adalah asisten akademik yang menyusun jalur belajar buku untuk mahasiswa.\n"
            . "Tujuan belajar mahasiswa: \"{$goal}\"\n"
            . "Tingkat kemampuan: {$level}\n\n"
            . "Daftar buku (format: id|judul|kategori|topik):\n{$list}\n\n"
            . "Pilih maksimal 4 buku yang paling relevan dan urutkan dari yang sebaiknya dibaca PERTAMA. "
            . "Balas HANYA satu baris per buku dengan format: id|alasan singkat (maksimal 18 kata, bahasa Indonesia, sebutkan kenapa cocok untuk tingkat {$level}). "
            . "Contoh:\n3|Membahas dasar SQL dan perancangan database secara bertahap\n"
            . "Jika tidak ada yang relevan, balas: kosong";

        $error = null;
        $results = collect();

        try {
            $response = Http::timeout(30)->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . config('services.gemini.key'),
                ['contents' => [['parts' => [['text' => $prompt]]]]]
            );

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text') ?? '';

                foreach (preg_split('/\r\n|\r|\n/', trim($text)) as $line) {
                    if (!str_contains($line, '|')) {
                        continue;
                    }

                    [$idPart, $reason] = array_map('trim', explode('|', $line, 2));
                    $id = (int) preg_replace('/\D/', '', $idPart);
                    $book = $books->firstWhere('id', $id);

                    if ($book && !$results->contains('id', $book->id)) {
                        $book->reason = $reason;
                        $book->step = $results->count() + 1;
                        $results->push($book);
                    }
                }
            } else {
                $error = 'AI gagal merespons (kode ' . $response->status() . '). Cek API key kamu.';
            }
        } catch (\Exception $e) {
            $error = 'Tidak bisa terhubung ke AI. Cek koneksi internet kamu.';
        }

        return view('recommendation.index', [
            'topic'   => $topic,
            'results' => $results,
            'error'   => $error,
            'goals'   => self::GOALS,
            'levels'  => self::LEVELS,
            'goal'    => $goal,
            'level'   => $level,
        ]);
    }
}
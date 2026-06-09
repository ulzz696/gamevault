<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Carousel hero - game terbaru
        $carousel_games = Game::with('reviews')->inRandomOrder()->limit(5)->get();

        // 2. Sidebar populer
        $rekomendasi_games = Game::with('reviews')->inRandomOrder()->limit(10)->get();

        // 3. Game populer (rating tertinggi)
        $populer_games = Game::with('reviews')->inRandomOrder()->limit(10)->get();

        // 4. Katalog utama dengan paginasi
        $games = Game::with('reviews')->latest()->paginate(15);

        // 5. Game terbaru (5 game paling baru ditambahkan)
        $new_releases = Game::with('reviews')->latest()->limit(8)->get();

        // 6. Game trending (berdasarkan jumlah review terbanyak)
        $trending_games = Game::with('reviews')
            ->withCount('reviews')
            ->orderBy('reviews_count', 'desc')
            ->limit(6)->get();

        // 7. Game gratis
        $free_games = Game::with('reviews')->where('price', 0)->limit(6)->get();

        // 8. Statistik untuk banner
        $stats = [
            'total_games'    => Game::count(),
            'total_reviews'  => \App\Models\Review::count(),
        ];

        // 9. Genre unik untuk section genre
        $genres = Game::select('genre')->distinct()->pluck('genre')
            ->flatMap(fn($g) => explode(',', $g))
            ->map(fn($g) => trim($g))
            ->filter()
            ->unique()
            ->values()
            ->take(8);

        return view('index', compact(
            'carousel_games', 'rekomendasi_games', 'populer_games',
            'games', 'new_releases', 'trending_games', 'free_games',
            'stats', 'genres'
        ));
    }
}
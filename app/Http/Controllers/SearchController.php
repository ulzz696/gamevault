<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request) {
        $keyword  = trim($request->get('q', ''));
        $platform = trim($request->get('platform', ''));
        $genre    = trim($request->get('genre', ''));

        $query = Game::with('reviews');

        if ($keyword) {
            $flexKeyword = str_replace(' ', '%', $keyword);
            $query->where(fn($q) => $q->where('name','LIKE',"%$flexKeyword%")->orWhere('description','LIKE',"%$flexKeyword%"));
        } elseif ($platform) {
            $query->where('platform', $platform);
        } elseif ($genre) {
            $query->where('genre', $genre);
        }

        $games = $query->get()->unique(fn($g) => strtolower($g->name).'_'.strtolower($g->platform));

        return view('search', compact('games','keyword','platform','genre'));
    }

    public function autocomplete(Request $request)
    {
        // 1. Tangkap kata kunci yang diketik user dari Javascript
        $search = $request->query('query');

        if ($search) {
            $flexSearch = str_replace(' ', '%', $search);
            // 2. Cari di database, game yang namanya MIRIP (LIKE) dengan ketikan
            $games = Game::where('name', 'LIKE', "%{$flexSearch}%")
                        ->limit(5) // Batasi maksimal 5 game yang muncul di dropdown
                        ->get(['id', 'name', 'image', 'price']); // Ambil data yang dibutuhkan saja

            // 3. Kirim kembali datanya ke Javascript dalam bentuk JSON
            return response()->json($games);
        }

        // Jika kosong, kembalikan array kosong
        return response()->json([]);
    }
}
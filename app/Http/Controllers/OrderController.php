<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Review; // Tambahkan ini agar lebih rapi
use Illuminate\Http\Request; // Tambahkan ini
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan riwayat pesanan
    public function index() {
        // Auth::check() sudah ditangani oleh routes/web.php
        $transaksi = Transaksi::with('details.game')
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();
                        
        return view('orders', compact('transaksi'));
    }

    // Menyimpan ulasan (rating & komentar)
    public function simpanReview(Request $request) {
        // Cek apakah user sudah pernah review game ini
        $cek_review = Review::where('user_id', Auth::id())
                          ->where('game_id', $request->game_id)
                          ->first();

        if($cek_review) {
            // Kalau sudah pernah, update yang lama
            $cek_review->rating = $request->rating;
            $cek_review->komentar = $request->komentar;
            $cek_review->save();
        } else {
            // Kalau belum, buat baru
            $review = new Review();
            $review->user_id = Auth::id();
            $review->game_id = $request->game_id;
            $review->rating = $request->rating;
            $review->komentar = $request->komentar;
            $review->save();
        }

        return redirect('/orders')->with('msg', 'Terima kasih atas ulasanmu!')->with('status', 'success');
    }
    
} // <--- PERHATIKAN: Kurung penutup class harus ada di PALING BAWAH
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download($id)
    {
        // ================================================================
        // ⚠️ PENTING: GANTI NAMA TABEL DI BAWAH INI SESUAI DENGAN DATABASENU
        // Cek phpMyAdmin, apa nama tabel transaksimu? (contoh: tb_transaksi, transactions, pesanan, dll)
        $nama_tabel_transaksi = 'tb_transaksi'; 
        
        // Cek phpMyAdmin, apa nama tabel detailnya? (contoh: tb_detail_transaksi, transaction_details, dll)
        $nama_tabel_detail = 'tb_detail_transaksi';
        // ================================================================

        // 1. Cari data transaksi milik user yang sedang login
        $trx = DB::table($nama_tabel_transaksi)
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        // Jika transaksi tidak ada atau bukan milik user ini, tolak aksesnya
        if (!$trx) {
            return abort(404, 'Transaksi tidak ditemukan atau Anda tidak memiliki akses.');
        }

        // 2. Ambil detail game apa saja yang dibeli di transaksi ini
        $details = DB::table($nama_tabel_detail)
            ->join('tb_games', $nama_tabel_detail . '.game_id', '=', 'tb_games.id')
            ->where($nama_tabel_detail . '.transaksi_id', $id)
            ->select('tb_games.name', $nama_tabel_detail . '.harga_saat_beli')
            ->get();

        // 3. Load tampilan struk (blade) dan kirim datanya
        $pdf = Pdf::loadView('invoice_pdf', [
            'trx' => $trx,
            'details' => $details,
            'user' => Auth::user()
        ]);

        // 4. Atur ukuran kertas ke A4
        $pdf->setPaper('A4', 'portrait');

        // 5. Download otomatis dengan nama file yang keren
        return $pdf->download('Invoice-GameVault-#' . $trx->id . '.pdf');
    }
}
<?php
namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function process() {
        if (!Auth::check()) return response()->json(['status'=>'error','message'=>'Silakan login']);

        $user = Auth::user();
        $items = Keranjang::with('game')->where('user_id', $user->id)->get();
        if ($items->isEmpty()) return response()->json(['status'=>'error','message'=>'Keranjang kosong']);

        $total = $items->sum(fn($k) => $k->game->price);

        // 1. Buat Transaksi dengan status PENDING sementara
        $trx = Transaksi::create(['user_id'=>$user->id,'total_bayar'=>$total,'status'=>'Pending']);

        $itemDetails = [];
        foreach ($items as $item) {
            DetailTransaksi::create([
                'transaksi_id'   => $trx->id,
                'game_id'        => $item->game_id,
                'harga_saat_beli'=> $item->game->price,
            ]);

            $itemDetails[] = [
                'id' => $item->game_id,
                'price' => $item->game->price,
                'quantity' => 1,
                'name' => substr($item->game->name, 0, 50)
            ];
        }

        // ========================================================
        // MIDTRANS CONFIGURATION (from .env)
        // ========================================================
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$clientKey    = env('MIDTRANS_CLIENT_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'GV-' . $trx->id . '-' . time(),
                'gross_amount' => $total,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $user->name ?? $user->username,
                'email' => $user->email,
            ]
        ];

        try {
            // Minta token ke Midtrans DULU
            $snapToken = Snap::getSnapToken($params);
            
            // JIKA BERHASIL: Baru hapus keranjang
            Keranjang::where('user_id', $user->id)->delete();
            
            return response()->json(['status'=>'success', 'snap_token'=>$snapToken, 'order_id'=>$trx->id]);
        } catch (\Exception $e) {
            // JIKA GAGAL: Hapus transaksi Pending biar gak nyangkut di Riwayat Pembelian
            DetailTransaksi::where('transaksi_id', $trx->id)->delete();
            $trx->delete();
            
            return response()->json(['status'=>'error', 'message'=>'Error dari Midtrans: ' . $e->getMessage()]);
        }
    }

    public function success(Request $request) {
        $trx = Transaksi::where('id', $request->order_id)->where('user_id', Auth::id())->first();
        if (!$trx) return response()->json(['status'=>'error']);

        $trx->status = 'Success';
        $trx->save();

        $user = Auth::user();
        $details = DetailTransaksi::with('game')->where('transaksi_id', $trx->id)->get();
        $detailsForEmail = [];
        foreach($details as $d) {
            $detailsForEmail[] = (object)[
                'name' => $d->game->name,
                'harga_saat_beli' => $d->harga_saat_beli
            ];
        }

        try {
            $pdf = Pdf::loadView('invoice_pdf', [
                'trx' => $trx,
                'details' => $detailsForEmail,
                'user' => $user
            ])->setPaper('A4', 'portrait');

            $pdfContent = $pdf->output();

            Mail::send('emails.lisensi', ['user' => $user, 'details' => $detailsForEmail], function($message) use ($user, $trx, $pdfContent) {
                $message->to($user->email)
                        ->subject('Lisensi Game & Invoice Pembelian - GameVault #' . $trx->id)
                        ->attachData($pdfContent, 'Invoice-GameVault-#' . $trx->id . '.pdf', [
                            'mime' => 'application/pdf',
                        ]);
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal kirim email: ' . $e->getMessage());
        }

        return response()->json(['status'=>'success']);
    }
}
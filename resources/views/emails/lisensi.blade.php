<!DOCTYPE html>
<html>
<head>
<style>
    body { background-color: #050505; color: #ffffff; font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
    .container { max-width: 600px; margin: 0 auto; background-color: #111111; border: 1px solid #333333; border-radius: 10px; padding: 30px; }
    .header { text-align: center; border-bottom: 2px solid #22d3ee; padding-bottom: 15px; margin-bottom: 25px; }
    .title { color: #22d3ee; font-size: 28px; font-weight: 900; letter-spacing: 3px; margin: 0; text-transform: uppercase; }
    .game-item { background-color: #1a1a1a; border-left: 4px solid #22d3ee; padding: 20px; margin-bottom: 15px; border-radius: 5px; }
    .game-name { font-size: 18px; font-weight: bold; margin-bottom: 10px; color: #ffffff; }
    .key-box { background-color: #000000; color: #22d3ee; padding: 12px; font-family: 'Courier New', Courier, monospace; font-size: 20px; text-align: center; letter-spacing: 4px; border: 1px dashed #22d3ee; border-radius: 5px; font-weight: bold; }
    .footer { text-align: center; color: #666666; font-size: 12px; margin-top: 30px; border-top: 1px solid #333333; padding-top: 15px; }
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <p class="title">GAMEVAULT</p>
            <p style="color: #888; margin-top: 5px; font-size: 14px;">Lisensi Game Digital & Bukti Pembelian</p>
        </div>

        <p>Halo <strong>{{ $user->name ?? $user->username }}</strong>,</p>
        <p>Pembayaranmu telah berhasil diverifikasi! Terima kasih telah mempercayakan GameVault sebagai tempat belanja lisensi game digitalmu.</p>
        <p>Berikut adalah daftar <strong>Activation Key (Lisensi)</strong> untuk game yang baru saja kamu beli. Lisensi ini bisa kamu *redeem* di platform yang sesuai (Steam/Epic Games/GV):</p>

        @foreach($details as $item)
        <div class="game-item">
            <div class="game-name">{{ $item->name }}</div>
            <div style="font-size: 12px; color: #888; margin-bottom: 5px;">Activation Key / Product Code:</div>
            <div class="key-box">
                GV-{{ strtoupper(\Illuminate\Support\Str::random(4)) }}-{{ strtoupper(\Illuminate\Support\Str::random(4)) }}-{{ strtoupper(\Illuminate\Support\Str::random(4)) }}
            </div>
        </div>
        @endforeach

        <p style="margin-top: 25px; color: #aaa; font-size: 14px;">
            📄 <strong>Catatan:</strong> Kami juga telah melampirkan Struk Bukti Pembayaran Resmi dalam format PDF pada email ini untuk keperluan pencatatanmu.
        </p>

        <p>Selamat bermain dan jadilah legenda!</p>

        <div class="footer">
            &copy; {{ date('Y') }} GameVault System. Email ini dibuat otomatis oleh sistem, mohon untuk tidak membalas email ini.
        </div>
    </div>
</body>
</html>
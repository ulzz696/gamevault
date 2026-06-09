<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice GameVault #{{ $trx->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 20px; }
        .header { border-bottom: 3px solid #22d3ee; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #111; font-size: 28px; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 14px; }
        
        .info-box { width: 100%; margin-bottom: 30px; }
        .info-box td { vertical-align: top; width: 50%; }
        .info-title { font-weight: bold; color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px; }
        .info-content { font-size: 15px; font-weight: bold; }

        .table-items { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table-items th { background-color: #f8f9fa; border-bottom: 2px solid #ddd; padding: 12px; text-align: left; font-size: 13px; text-transform: uppercase; color: #555; }
        .table-items td { border-bottom: 1px solid #eee; padding: 12px; font-size: 14px; }
        .text-right { text-align: right !important; }

        .total-box { float: right; width: 300px; border-top: 2px solid #22d3ee; padding-top: 15px; }
        .total-row { width: 100%; font-size: 18px; font-weight: bold; }
        .total-row td { padding: 5px 0; }
        
        .footer { clear: both; margin-top: 50px; text-align: center; color: #888; font-size: 12px; padding-top: 20px; border-top: 1px solid #eee; }
        .badge-success { background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body>

    <div class="header">
        <h1>GAMEVAULT</h1>
        <p>Digital Game License Provider &bull; Official Receipt</p>
    </div>

    <table class="info-box">
        <tr>
            <td>
                <div class="info-title">Ditagihkan Kepada:</div>
                <div class="info-content">{{ $user->name ?? $user->username }}</div>
                <div style="font-size: 13px; color: #666; margin-top: 3px;">{{ $user->email }}</div>
            </td>
            <td class="text-right">
                <div class="info-title">Detail Transaksi:</div>
                <div class="info-content">Order ID: #{{ $trx->id }}</div>
                <div style="font-size: 13px; color: #666; margin-top: 3px;">Tanggal: {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }} WIB</div>
                <div style="margin-top: 8px;"><span class="badge-success">LUNAS</span></div>
            </td>
        </tr>
    </table>

    <table class="table-items">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="65%">Deskripsi Produk (Lisensi Game)</th>
                <th width="30%" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_saat_beli, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total-box">
        <tr class="total-row">
            <td>TOTAL BAYAR</td>
            <td class="text-right" style="color: #0891b2;">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah berbelanja di GameVault!<br>
        Lisensi digital Anda telah diaktifkan di akun Anda. Dokumen ini sah dan diterbitkan secara otomatis oleh sistem.
    </div>

</body>
</html>
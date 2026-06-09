<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - GameVault</title>
    <style>
        /* CSS Khusus untuk DomPDF agar rapi saat dicetak */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            width: 100%;
            border-bottom: 3px solid #22d3ee;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header table {
            width: 100%;
            border: none;
        }
        .header td {
            border: none;
            padding: 0;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            color: #111;
            letter-spacing: 2px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .summary-box {
            background-color: #f8f9fa;
            border-left: 5px solid #22d3ee;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .summary-box table {
            width: 100%;
            border: none;
        }
        .summary-box td {
            border: none;
            padding: 5px 0;
            font-size: 13px;
        }
        .total-highlight {
            font-size: 16px;
            font-weight: bold;
            color: #0f766e;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table.data-table th {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .status-success {
            color: #16a34a;
            font-weight: bold;
        }
        .status-pending {
            color: #ca8a04;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid #eee;
            text-align: right;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td style="width: 60%;">
                    <div class="title">GAMEVAULT</div>
                    <div class="subtitle">Laporan Rekapitulasi Transaksi Penjualan</div>
                </td>
                <td style="width: 40%; text-align: right;">
                    <strong>Tanggal Cetak:</strong> {{ date('d F Y') }}<br>
                    <strong>Waktu:</strong> {{ date('H:i:s') }} WIB<br>
                    <strong>Dicetak Oleh:</strong> Administrator
                </td>
            </tr>
        </table>
    </div>

    <div class="summary-box">
        <table>
            <tr>
                <td style="width: 50%;">
                    <strong>Total Seluruh Transaksi:</strong> {{ $transaksi->count() }} Pesanan
                </td>
                <td style="width: 50%; text-align: right;">
                    Total Pendapatan (Sukses): <br>
                    <span class="total-highlight">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">ID Order</th>
                <th style="width: 20%;">Tanggal & Waktu</th>
                <th style="width: 20%;">Nama Pembeli</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 20%; text-align: right;">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $t)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>#ORD-{{ $t->id }}</strong></td>
                <td>{{ $t->created_at ? $t->created_at->format('d/m/Y H:i') : '-' }}</td>
                <td>
                    {{ $t->nama_pembeli ?? 'Tidak ada nama' }}<br>
                    <span style="font-size: 10px; color: #666;">({{ $t->username }})</span>
                </td>
                <td>
                    @if($t->status == 'Success')
                        <span class="status-success">Sukses</span>
                    @else
                        <span class="status-pending">Pending</span>
                    @endif
                </td>
                <td class="text-right"><strong>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 30px;">Belum ada data transaksi di sistem.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>&copy; {{ date('Y') }} GameVault System. Dokumen ini di-generate secara otomatis dan sah.</p>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan - {{ $penjualan->kode }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
            max-width: 300px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
        }
        .info {
            margin-bottom: 10px;
        }
        .info table {
            width: 100%;
            border-collapse: collapse;
        }
        .info th, .info td {
            text-align: left;
            padding: 2px 0;
        }
        .items {
            margin-bottom: 10px;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items th, .items td {
            padding: 3px 0;
            text-align: left;
        }
        .items .qty {
            text-align: center;
            width: 30px;
        }
        .items .price {
            text-align: right;
            width: 60px;
        }
        .total {
            border-top: 1px solid #000;
            padding-top: 5px;
            text-align: right;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>CAFFE SHOP</h2>
        <p>Jl. Contoh No. 123<br>
        Kota, Provinsi 12345<br>
        Telp: (021) 12345678</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <th>No. Transaksi:</th>
                <td>{{ $penjualan->kode }}</td>
            </tr>
            <tr>
                <th>Tanggal:</th>
                <td>{{ $penjualan->tanggal->format('d/m/Y H:i') }}</td>
            </tr>
            @if($penjualan->pelanggan)
            <tr>
                <th>Pelanggan:</th>
                <td>{{ $penjualan->pelanggan->nama }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="divider"></div>

    <div class="items">
        <table>
            <thead>
                <tr>
                    <th colspan="3">Item</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan->detailPenjualans as $detail)
                <tr>
                    <td colspan="3">
                        <strong>{{ $detail->barang->nama }}</strong>
                    </td>
                </tr>
                <tr>
                    <td class="qty">{{ $detail->jumlah }}x</td>
                    <td class="price">@Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    @if($detail->diskon_persen > 0)
                    <td class="price">@Rp {{ number_format($detail->harga_satuan * $detail->jumlah * (1 - $detail->diskon_persen / 100), 0, ',', '.') }}</td>
                    @else
                    <td class="price">@Rp {{ number_format($detail->harga_satuan * $detail->jumlah, 0, ',', '.') }}</td>
                    @endif
                </tr>
                @if($detail->diskon_persen > 0)
                <tr>
                    <td colspan="2" style="font-size: 10px; padding-left: 10px;">Diskon {{ $detail->diskon_persen }}%</td>
                    <td class="price" style="font-size: 10px;">-@Rp {{ number_format($detail->harga_satuan * $detail->jumlah * ($detail->diskon_persen / 100), 0, ',', '.') }}</td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="divider"></div>

    <div class="total">
        <strong>TOTAL: @Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
    </div>

    <div class="footer">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
        <p>Printed: {{ now()->format('d/m/Y H:i:s') }}</p>
                        <div style="text-align: center; margin-top: 10px;">
                            {!! QrCode::format('svg')->size(100)->generate($penjualan->kode) !!}
                            <p style="font-size: 8px; margin: 5px 0 0 0;">{{ $penjualan->kode }}</p>
                        </div>
    </div>
</body>
</html>

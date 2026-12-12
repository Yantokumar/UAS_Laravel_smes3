<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi {{ $transaction->transaction_code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #1b1b18;
        }
        h3 {
            text-align: center;
            margin-bottom: 4px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }
        .meta {
            margin-bottom: 16px;
        }
        .meta p {
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            font-weight: bold;
            background-color: #fafafa;
        }
    </style>
</head>
<body>
    <h3>BUKTI TRANSAKSI</h3>
    <div class="subtitle">UAS_Bahrudin Yusup Caruban</div>

    <div class="meta">
        <p><strong>Kode Transaksi:</strong> {{ $transaction->transaction_code }}</p>
        <p><strong>Pelanggan:</strong> {{ $transaction->customer_name ?? 'Pelanggan' }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="6%" class="text-center">No</th>
                <th width="40%">Nama Produk</th>
                <th width="20%" class="text-right">Harga</th>
                <th width="12%" class="text-center">Qty</th>
                <th width="22%" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Total Pembayaran</td>
                <td class="text-right">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px; font-size: 10px; text-align: center;">
        <hr>
        Dicetak pada: {{ date('d-m-Y H:i:s') }}
    </div>
</body>
</html>

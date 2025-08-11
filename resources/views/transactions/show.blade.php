<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: auto; }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th { background: #f4f4f4; }
        .btn { padding: 6px 10px; text-decoration: none; color: white; border-radius: 4px; }
        .btn-back { background: #3498db; }
    </style>
</head>
<body>
<div class="container">
    <h2>Detail Transaksi</h2>
    <table>
        <tr>
            <th>Nama</th>
            <td>{{ $transaction->name }}</td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td>{{ $transaction->date }}</td>
        </tr>
        <tr>
            <th>Jumlah</th>
            <td>{{ number_format($transaction->amount, 0, ',', '.') }}</td>
        </tr>
    </table>
    <br>
    <a href="{{ route('transactions.index') }}" class="btn btn-back">Kembali</a>
</div>
</body>
</html>

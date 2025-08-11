<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: auto; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="date"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            margin-top: 15px;
            padding: 8px 14px;
            border: none;
            color: white;
            background: #27ae60;
            border-radius: 4px;
            cursor: pointer;
        }
        a {
            padding: 8px 14px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Transaksi</h2>
    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nama</label>
        <input type="text" name="name" id="name" value="{{ old('name', $transaction->name) }}" required>

        <label for="date">Tanggal</label>
        <input type="date" name="date" id="date" value="{{ old('date', $transaction->date) }}" required>

        <label for="amount">Jumlah</label>
        <input type="number" name="amount" id="amount" value="{{ old('amount', $transaction->amount) }}" required>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('transactions.index') }}">Batal</a>
    </form>
</div>
</body>
</html>

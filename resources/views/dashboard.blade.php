<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>
</head>
<body>
    <h1>ERP Starter Dashboard</h1>
    <h2>Daftar Produk</h2>
    <ul>
        @foreach($products as $product)
            <li>
                {{ $product['name'] }} - stock: {{ $product['stock'] }}
            </li>
        @endforeach
    </ul>
    <h2>Daftar Penjualan</h2>
    <ul>
        @foreach($transactions as $transaction)
            <li>
                Invoice: {{ $transaction['invoice'] }} |
                Customer: {{ $transaction['customer'] }} |
                Total: Rp{{ number_format($transaction['total']) }} 
            </li>
        @endforeach
    </ul>
</body>
</html>
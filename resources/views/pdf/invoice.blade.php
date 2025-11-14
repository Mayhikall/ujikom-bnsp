<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Belanja - Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .header { text-align: center; margin-bottom: 20px; }
        .info-table td { border: none; padding: 4px; }
        .total { font-weight: bold; }
        .right { text-align: right; }
        .signature { margin-top: 40px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>MediShop</h1>
        <h3>Toko Alat Kesehatan</h3>
        <p>Laporan Belanja Anda</p>
    </div>

    <table class="info-table">
    <tr>
        <td>User ID : {{ $order->user->id }}</td>
        <td>Tanggal : {{ $order->created_at->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <td>Nama : {{ $order->user->name }}</td>
        <td>ID Paypal : {{ $order->user->paypal_id }}</td>
    </tr>
    <tr>
        <td>Alamat : {{ $order->user->address }}</td>
        <td>Cara Bayar : ({{ $order->payment_method }})</td>
    </tr>
    <tr>
        <td>No HP : {{ $order->user->contact_no }}</td>
        <td></td>
    </tr>
</table>


    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk dengan ID nya</th>
                <th>Jumlah</th>
                <th class="right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $index => $item)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $item->product->name }} - {{ $item->product->sku ?? 'ID'.$item->product->id }}</td>
                <td>{{ $item->quantity }}</td>
                <td class="right">
                    Rp. {{ number_format($item->price_per_item * $item->quantity, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="3" class="right">Total belanja (termasuk pajak):</td>
                <td class="right">Rp. {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="signature">
        <p>Tanda Tangan Toko</p>
        <br><br><br>
        <p>________________________</p>
    </div>
</body>
</html>

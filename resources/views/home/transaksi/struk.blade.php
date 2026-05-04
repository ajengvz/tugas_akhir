<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>
    <style>
        body {
            font-family: monospace;
            width: 250px;
            margin: auto;
        }
        h4, p {
            text-align: center;
            margin: 5px 0;
        }
        table {
            width: 100%;
            font-size: 12px;
        }
        td {
            padding: 3px 0;
        }
        .total {
            border-top: 1px dashed black;
            margin-top: 5px;
            padding-top: 5px;
        }
    </style>
</head>
<body onload="window.print()">

<h4>TOKO PERANGKO</h4>
<p>{{ $transaksi->tanggal_format ?? $transaksi->tanggal }}</p>
<p>Kasir: {{ $transaksi->admin->username ?? '-' }}</p>

<hr>

@foreach($transaksi->detail as $d)
<table>
<tr>
    <td>{{ $d->perangko->nama }}</td>
</tr>
<tr>
    <td>{{ $d->jumlah }} x {{ number_format($d->harga_satuan) }}</td>
    <td align="right">{{ number_format($d->subtotal) }}</td>
</tr>
</table>
@endforeach

<div class="total">
<table>
<tr>
    <td>Total</td>
    <td align="right">{{ number_format($transaksi->total_harga) }}</td>
</tr>
</table>
</div>

<hr>
<p>Terima Kasih 🙏</p>

</body>
</html> 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaction->invoice_number }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            width: 300px;
            margin: 20px auto;
            color: #000;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 4px 0;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
        }

        @media print {
            button {
                display: none;
            }

            body {
                margin: 0 auto;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="center">
        <h3>AGRI POS</h3>
        <p>Struk Penjualan</p>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td>Invoice</td>
            <td class="right">
                {{ $transaction->invoice_number }}
            </td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td class="right">
                {{ $transaction->created_at->format('d/m/Y H:i') }}
            </td>
        </tr>

        <tr>
            <td>Kasir</td>
            <td class="right">
                {{ $transaction->user->name ?? '-' }}
            </td>
        </tr>

        <tr>
            <td>Pelanggan</td>
            <td class="right">
                {{ $transaction->customer_name ?: 'Umum' }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        @foreach($transaction->items as $item)
            <tr>
                <td colspan="2">
                    <strong>{{ $item->product_name }}</strong>
                </td>
            </tr>

            <tr>
                <td>
                    {{ $item->qty }} x
                    {{ number_format($item->price, 0, ',', '.') }}
                </td>

                <td class="right">
                    {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">
                {{ number_format($transaction->subtotal, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Diskon</td>
            <td class="right">
                {{ number_format($transaction->discount, 0, ',', '.') }}
            </td>
        </tr>

        <tr class="total">
            <td>Total</td>
            <td class="right">
                {{ number_format($transaction->total, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Dibayar</td>
            <td class="right">
                {{ number_format($transaction->paid_amount, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Sisa</td>
            <td class="right">
                {{ number_format($transaction->remaining_amount, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Kembalian</td>
            <td class="right">
                {{ number_format($transaction->change_amount, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="center">
        <p>Terima kasih telah berbelanja!</p>
        <p>AGRI POS</p>
    </div>

</body>
</html>

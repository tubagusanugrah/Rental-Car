<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Pembayaran Berhasil</title>
</head>

<body style="font-family: Arial, sans-serif; background-color:#f4f4f4; margin:0; padding:20px;">
    <table align="center" cellpadding="0" cellspacing="0" width="600"
        style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);">
        <tr>
            <td
                style="background:linear-gradient(135deg, #667eea, #764ba2); padding:30px; text-align:center; color:#fff;">
                <h1 style="margin:0; font-size:24px;">Pembayaran Berhasil 🚀</h1>
                <p style="margin:5px 0 0;">Invoice: <strong>{{ $transaction->invoice_number }}</strong></p>
                <p style="margin:0;">Status: <strong
                        style="text-transform:capitalize;">{{ $transaction->status }}</strong></p>
            </td>
        </tr>
        <tr>
            <td style="padding:30px;">
                <p>Halo <strong>{{ $transaction->user->name }}</strong>,</p>
                <p>Terima kasih telah melakukan transaksi. Berikut detail pesanan Anda:</p>

                <!-- Table -->
                <table width="100%" cellpadding="8" cellspacing="0" border="1"
                    style="border-collapse:collapse; border:1px solid #ddd; margin-top:20px;">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th align="left">Mobil</th>
                            <th align="left">Tanggal Sewa</th>
                            <th align="right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->items as $item)
                            <tr>
                                <td>{{ $item->car->name }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->rental_date)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($item->return_date)->format('d M Y') }}
                                </td>
                                <td align="right">Rp{{ number_format($item->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" align="right" style="font-weight:bold;">Grand Total</td>
                            <td align="right" style="font-weight:bold; color:#28a745;">
                                Rp{{ number_format($transaction->items->sum('total_price'), 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Button -->
                <div style="text-align:center; margin-top:30px;">
                    <a href="{{ route('transaction.detail', $transaction->id) }}"
                        style="background:#28a745; color:#fff; padding:12px 24px; 
                              text-decoration:none; border-radius:5px; font-weight:bold;">
                        Lihat Detail Transaksi
                    </a>
                </div>

                <p style="margin-top:30px;">Terima kasih,<br><strong>{{ config('app.name') }}</strong></p>
            </td>
        </tr>
    </table>
</body>

</html>

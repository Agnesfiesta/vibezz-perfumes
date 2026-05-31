<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faktura {{ $order->order_number }} - Vibezz Perfumes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 12px; color: #333; line-height: 1.5; }
        .invoice { max-width: 800px; margin: 0 auto; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 2px solid #1a1a2e; padding-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; color: #1a1a2e; margin-bottom: 5px; }
        .company-info { font-size: 11px; color: #666; line-height: 1.8; }
        .invoice-title { text-align: right; }
        .invoice-title h1 { font-size: 28px; color: #1a1a2e; text-transform: uppercase; letter-spacing: 2px; }
        .invoice-title p { font-size: 11px; color: #666; margin-top: 5px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .meta-box { width: 48%; }
        .meta-box h3 { font-size: 11px; text-transform: uppercase; color: #999; margin-bottom: 8px; letter-spacing: 1px; }
        .meta-box p { font-size: 12px; line-height: 1.8; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        thead th { background: #f8f9fa; padding: 12px 15px; text-align: left; font-size: 11px; text-transform: uppercase; color: #666; border-bottom: 2px solid #dee2e6; }
        thead th:last-child { text-align: right; }
        tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 12px; }
        tbody td:last-child { text-align: right; }
        .totals { margin-left: auto; width: 280px; }
        .totals-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 12px; }
        .totals-row.total { border-top: 2px solid #1a1a2e; margin-top: 8px; padding-top: 12px; font-size: 16px; font-weight: bold; color: #1a1a2e; }
        .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; font-size: 10px; color: #999; }
        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .invoice { padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="no-print" style="text-align: center; margin-bottom: 20px;">
            <button onclick="window.print()" style="padding: 10px 30px; background: #1a1a2e; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                Drukuj fakturę
            </button>
        </div>

        <div class="header">
            <div>
                <div class="company-name">Vibezz Perfumes</div>
                <div class="company-info">
                    Vibezz Perfumes Sp. z o.o.<br>
                    ul. Kwiatowa 15<br>
                    00-001 Warszawa<br>
                    NIP: 5250000000<br>
                    kontakt@vibezz.pl
                </div>
            </div>
            <div class="invoice-title">
                <h1>Faktura</h1>
                <p>Nr: {{ $order->order_number }}<br>
                Data wystawienia: {{ $order->created_at->format('d.m.Y') }}</p>
            </div>
        </div>

        <div class="meta">
            <div class="meta-box">
                <h3>Sprzedawca</h3>
                <p>
                    Vibezz Perfumes Sp. z o.o.<br>
                    ul. Kwiatowa 15<br>
                    00-001 Warszawa<br>
                    NIP: 5250000000
                </p>
            </div>
            <div class="meta-box">
                <h3>Nabywca</h3>
                <p>
                    {{ $order->shipping_name }}<br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_postal_code }} {{ $order->shipping_city }}<br>
                    @if($order->shipping_phone)
                        Tel: {{ $order->shipping_phone }}
                    @endif
                </p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Lp.</th>
                    <th>Nazwa produktu</th>
                    <th>Ilość</th>
                    <th>Cena jedn. brutto</th>
                    <th>Wartość brutto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2, ',', ' ') }} zł</td>
                        <td>{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} zł</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-row">
                <span>Produkty:</span>
                <span>{{ number_format($order->subtotal ?? $order->total - ($order->shipping_cost ?? 0), 2, ',', ' ') }} zł</span>
            </div>
            <div class="totals-row">
                <span>Dostawa:</span>
                <span>{{ number_format($order->shipping_cost ?? 0, 2, ',', ' ') }} zł</span>
            </div>
            @if(($order->discount ?? 0) > 0)
                <div class="totals-row">
                    <span>Rabat:</span>
                    <span>-{{ number_format($order->discount, 2, ',', ' ') }} zł</span>
                </div>
            @endif
            <div class="totals-row total">
                <span>Do zapłaty:</span>
                <span>{{ number_format($order->total, 2, ',', ' ') }} zł</span>
            </div>
        </div>

        <div class="footer">
            <p>Vibezz Perfumes Sp. z o.o. | ul. Kwiatowa 15, 00-001 Warszawa | NIP: 5250000000</p>
            <p style="margin-top: 5px;">Dokument wygenerowany elektronicznie i jest ważny bez podpisu.</p>
        </div>
    </div>
</body>
</html>

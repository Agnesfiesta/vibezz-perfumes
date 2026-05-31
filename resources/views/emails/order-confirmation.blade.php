<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potwierdzenie zamówienia - Vibezz Perfumes</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <!-- Wrapper -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 40px 20px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);">

                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e3a5f 0%, #2d5a8e 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: bold; letter-spacing: 1px;">Vibezz Perfumes</h1>
                            <p style="margin: 8px 0 0; color: #a3bfdb; font-size: 13px; text-transform: uppercase; letter-spacing: 2px;">Potwierdzenie zamówienia</p>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding: 40px 30px 20px;">
                            <h2 style="margin: 0 0 10px; color: #1f2937; font-size: 22px;">Dziękujemy za zamówienie!</h2>
                            <p style="margin: 0; color: #6b7280; font-size: 15px; line-height: 1.6;">
                                Cześć {{ $order->customer_name ?? 'Kliencie' }},<br>
                                Twoje zamówienie zostało przyjęte do realizacji. Poniżej znajdziesz szczegóły zamówienia.
                            </p>
                        </td>
                    </tr>

                    <!-- Order Number -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f7ff; border-radius: 8px; border: 1px solid #dbeafe;">
                                <tr>
                                    <td style="padding: 20px; text-align: center;">
                                        <p style="margin: 0 0 5px; color: #6b7280; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Numer zamówienia</p>
                                        <p style="margin: 0; color: #1e3a5f; font-size: 24px; font-weight: bold;">#{{ $order->order_number ?? $order->id }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- Items List -->
                    <tr>
                        <td style="padding: 0 30px 20px;">
                            <h3 style="margin: 0 0 15px; color: #1f2937; font-size: 16px; font-weight: 600;">Zamówione produkty</h3>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                                <!-- Table Header -->
                                <tr>
                                    <td style="padding: 10px 0; border-bottom: 2px solid #e5e7eb; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Produkt</td>
                                    <td style="padding: 10px 0; border-bottom: 2px solid #e5e7eb; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; text-align: center;">Ilość</td>
                                    <td style="padding: 10px 0; border-bottom: 2px solid #e5e7eb; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; text-align: right;">Cena</td>
                                </tr>
                                <!-- Items -->
                                @foreach($order->items as $item)
                                <tr>
                                    <td style="padding: 15px 0; border-bottom: 1px solid #f3f4f6; color: #1f2937; font-size: 14px;">{{ $item->product_name ?? $item->product->name }}</td>
                                    <td style="padding: 15px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280; font-size: 14px; text-align: center;">{{ $item->quantity }}</td>
                                    <td style="padding: 15px 0; border-bottom: 1px solid #f3f4f6; color: #1f2937; font-size: 14px; text-align: right; font-weight: 600;">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} zł</td>
                                </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>

                    <!-- Totals -->
                    <tr>
                        <td style="padding: 0 30px 30px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9fafb; border-radius: 8px;">
                                <tr>
                                    <td style="padding: 15px 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 5px 0; color: #6b7280; font-size: 14px;">Produkty:</td>
                                                <td style="padding: 5px 0; color: #1f2937; font-size: 14px; text-align: right;">{{ number_format($order->subtotal ?? $order->total - ($order->shipping_cost ?? 0), 2, ',', ' ') }} zł</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px 0; color: #6b7280; font-size: 14px;">Dostawa:</td>
                                                <td style="padding: 5px 0; color: #1f2937; font-size: 14px; text-align: right;">{{ number_format($order->shipping_cost ?? 0, 2, ',', ' ') }} zł</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding: 10px 0 0; border-top: 1px solid #e5e7eb;"></td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px 0; color: #1f2937; font-size: 18px; font-weight: bold;">Razem:</td>
                                                <td style="padding: 5px 0; color: #1e3a5f; font-size: 18px; font-weight: bold; text-align: right;">{{ number_format($order->total, 2, ',', ' ') }} zł</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- Shipping Info -->
                    <tr>
                        <td style="padding: 0 30px 30px;">
                            <h3 style="margin: 0 0 15px; color: #1f2937; font-size: 16px; font-weight: 600;">Dane dostawy</h3>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9fafb; border-radius: 8px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 5px; color: #1f2937; font-size: 14px; font-weight: 600;">{{ $order->shipping_name ?? $order->customer_name }}</p>
                                        <p style="margin: 0; color: #6b7280; font-size: 14px; line-height: 1.6;">
                                            {{ $order->shipping_address ?? $order->address }}<br>
                                            {{ $order->shipping_postal_code ?? $order->postal_code }} {{ $order->shipping_city ?? $order->city }}
                                        </p>
                                        @if($order->shipping_method ?? null)
                                            <p style="margin: 10px 0 0; color: #6b7280; font-size: 13px;">
                                                <strong>Metoda dostawy:</strong> {{ $order->shipping_method }}
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Next Steps -->
                    <tr>
                        <td style="padding: 0 30px 30px;">
                            <h3 style="margin: 0 0 10px; color: #1f2937; font-size: 16px; font-weight: 600;">Co dalej?</h3>
                            <p style="margin: 0; color: #6b7280; font-size: 14px; line-height: 1.6;">
                                Twoje zamówienie zostanie przygotowane i wysłane w ciągu 1-3 dni roboczych. Otrzymasz osobny e-mail z numerem śledzenia przesyłki, gdy paczka zostanie nadana.
                            </p>
                        </td>
                    </tr>

                    <!-- CTA Button -->
                    <tr>
                        <td style="padding: 0 30px 40px; text-align: center;">
                            <a href="{{ url('/account/orders/' . ($order->order_number ?? $order->id)) }}" style="display: inline-block; padding: 14px 30px; background-color: #1e3a5f; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 8px;">
                                Sprawdź status zamówienia
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0 0 5px; color: #6b7280; font-size: 13px;">Vibezz Perfumes Sp. z o.o.</p>
                            <p style="margin: 0 0 5px; color: #9ca3af; font-size: 12px;">ul. Kwiatowa 15, 00-001 Warszawa</p>
                            <p style="margin: 0 0 15px; color: #9ca3af; font-size: 12px;">
                                <a href="mailto:kontakt@vibezz-perfumes.pl" style="color: #6b7280; text-decoration: none;">kontakt@vibezz-perfumes.pl</a> |
                                <a href="tel:+48221234567" style="color: #6b7280; text-decoration: none;">+48 22 123 45 67</a>
                            </p>
                            <p style="margin: 0; color: #9ca3af; font-size: 11px;">
                                Wiadomość została wygenerowana automatycznie. Prosimy na nią nie odpowiadać.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>

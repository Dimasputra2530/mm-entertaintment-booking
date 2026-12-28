<!doctype html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 34px 38px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 11px; }
        h1, h2, p { margin: 0; }
        .header, .details, .totals { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: top; }
        .brand { color: #102a43; font-size: 20px; font-weight: bold; }
        .muted { color: #64748b; line-height: 1.6; }
        .title { color: #102a43; font-size: 26px; font-weight: bold; text-align: right; }
        .meta { text-align: right; line-height: 1.7; }
        .section { margin-top: 28px; }
        .section-title { color: #64748b; font-size: 9px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 7px; }
        .customer { line-height: 1.7; }
        .details th { background: #102a43; color: #fff; font-size: 9px; padding: 10px 8px; text-align: left; }
        .details td { border-bottom: 1px solid #e2e8f0; padding: 10px 8px; }
        .right { text-align: right; }
        .totals { margin-top: 12px; }
        .totals td { padding: 6px 8px; }
        .grand-total { color: #102a43; font-size: 14px; font-weight: bold; }
        .payment { margin-top: 22px; background: #f1f5f9; padding: 12px; line-height: 1.8; }
        .thanks { border-top: 1px solid #e2e8f0; color: #64748b; margin-top: 36px; padding-top: 14px; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <p class="brand">MM Entertainment</p>
                @if (!empty($issuerContact['address']))
                    <p class="muted">{{ $issuerContact['address'] }}</p>
                @endif
                @if (!empty($issuerContact['phone']))
                    <p class="muted">Telp: {{ $issuerContact['phone'] }}</p>
                @endif
                @if (!empty($issuerContact['email']))
                    <p class="muted">Email: {{ $issuerContact['email'] }}</p>
                @endif
            </td>
            <td>
                <h1 class="title">INVOICE</h1>
                <p class="meta"><strong>{{ $invoice->invoice_number }}</strong></p>
                <p class="meta muted">Tanggal: {{ $invoice->issued_at->format('d/m/Y') }}</p>
                <p class="meta muted">Status: Lunas</p>
            </td>
        </tr>
    </table>

    <div class="section">
        <p class="section-title">Ditagihkan kepada</p>
        <div class="customer">
            <strong>{{ $booking->customer->name }}</strong><br>
            {{ $booking->customer->email }}<br>
            {{ $booking->customer->phone ?? '-' }}
        </div>
    </div>

    <div class="section">
        <p class="section-title">Detail reservasi</p>
        <div class="customer">
            <strong>Kode booking:</strong> {{ $booking->booking_code }}<br>
            <strong>Ruangan:</strong> {{ $booking->room->name }}<br>
            <strong>Jadwal:</strong>
            {{ $booking->check_in_at?->format('d/m/Y H:i') ?? $booking->start_date?->format('d/m/Y') ?? '-' }}
            &ndash;
            {{ $booking->check_out_at?->format('d/m/Y H:i') ?? $booking->end_date?->format('d/m/Y') ?? '-' }}
        </div>
    </div>

    <div class="section">
        <table class="details">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="right">Qty</th>
                    <th class="right">Harga satuan</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($booking->details as $detail)
                    <tr>
                        <td>{{ $detail->time_slot_label ?: ($detail->package?->name ?? ucfirst($detail->item_type)) }}</td>
                        <td class="right">{{ $detail->quantity }}</td>
                        <td class="right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td>{{ $booking->room->name }}</td>
                        <td class="right">1</td>
                        <td class="right">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <table class="totals">
            <tr>
                <td class="right grand-total">Total dibayar</td>
                <td class="right grand-total" width="30%">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="payment">
        <strong>Pembayaran: Lunas</strong><br>
        Tanggal pembayaran: {{ ($payment->paid_at ?? $invoice->issued_at)->format('d/m/Y H:i') }}
    </div>

    <p class="thanks">Terima kasih telah memilih MM Entertainment.</p>
</body>
</html>

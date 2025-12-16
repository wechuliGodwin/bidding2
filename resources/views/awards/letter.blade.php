<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Award Letter – {{ $bid->award_reference }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1,h2,h3 { margin: 0 0 8px; }
        .muted { color: #6b7280; }
        .section { margin-top: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; }
        th { background: #f3f4f6; text-transform: uppercase; font-size: 10px; letter-spacing: .06em; }
    </style>
</head>
<body>
    <h2>Award Letter</h2>
    <div class="muted">Reference: {{ $bid->award_reference }} • Date: {{ $bid->decided_at ?? now() }}</div>

    <div class="section">
        <p>Dear {{ $bid->bidder_name }},</p>
        <p>
            We are pleased to inform you that your bid has been <strong>awarded</strong> as detailed below.
        </p>
    </div>

    <div class="section">
        <table>
            <tr>
                <th style="width: 50%">Asset Details</th>
                <th style="width: 50%">Award Details</th>
            </tr>
            <tr>
                <td>
                    <strong>Asset:</strong> {{ $asset->name }}<br>
                    <strong>ID:</strong> {{ $asset->id }}<br>
                    <strong>Size:</strong> {{ $asset->size ?? 'N/A' }}<br>
                    <strong>Category:</strong> {{ $asset->category ?? 'N/A' }}
                </td>
                <td>
                    <strong>Awarded Quantity:</strong> {{ $bid->awarded_quantity }}<br>
                    <strong>Unit Price:</strong>
                    @if(!is_null($bid->unit_price))
                        Ksh {{ number_format($bid->unit_price, 2) }}
                    @else
                        N/A
                    @endif
                    <br>
                    <strong>Estimated Total:</strong>
                    @if(!is_null($bid->unit_price) && $bid->awarded_quantity)
                        Ksh {{ number_format($bid->unit_price * $bid->awarded_quantity, 2) }}
                    @else
                        N/A
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="muted">
            This award is subject to completion of the required payment and collection arrangements
            as communicated by the committee. Please keep this letter for your records.
        </p>
    </div>

    <div class="section">
        <p>Regards,<br>Asset Disposal Committee</p>
    </div>
</body>
</html>

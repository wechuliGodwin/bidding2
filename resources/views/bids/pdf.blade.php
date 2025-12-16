<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bid {{ $bidSession->reference }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }
        h1, h2, h3, h4 {
            margin: 0 0 6px;
        }
        .small { font-size: 10px; }
        .muted { color: #6b7280; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 4px 6px;
        }
        th {
            background: #f3f4f6;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.06em;
        }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <h2>Asset Disposal Bid</h2>
    <p class="small muted">Reference: {{ $bidSession->reference }}</p>

    <table>
        <tr>
            <th style="width: 50%;">Bidder Information</th>
            <th style="width: 50%;">Bid Information</th>
        </tr>
        <tr>
            <td>
                <strong>Name:</strong> {{ $bidSession->bidder_name }}<br>
                <strong>Email:</strong> {{ $bidSession->bidder_email }}<br>
                <strong>Phone:</strong> {{ $bidSession->bidder_phone ?? '—' }}<br>
            </td>
            <td>
                <strong>Reference:</strong> {{ $bidSession->reference }}<br>
                <strong>Submitted:</strong> {{ $bidSession->created_at }}<br>
                <strong>Total Amount:</strong>
                @if(!is_null($bidSession->total_amount))
                    Ksh {{ number_format($bidSession->total_amount, 2) }}
                @else
                    Not specified
                @endif
            </td>
        </tr>
    </table>

    <h3 style="margin-top: 12px;">Items</h3>
    <table>
        <thead>
            <tr>
                <th>Asset</th>
                <th>Size / Category</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Price (Ksh)</th>
                <th class="text-right">Line Total (Ksh)</th>
            </tr>
        </thead>
        <tbody>
        @foreach($bidSession->items as $item)
            <tr>
                <td>
                    {{ $item->asset->name }}<br>
                    @if($item->remarks)
                        <span class="small muted">{{ $item->remarks }}</span>
                    @endif
                </td>
                <td class="small">
                    Size: {{ $item->asset->size ?? 'N/A' }}<br>
                    Category: {{ $item->asset->category ?? 'N/A' }}
                </td>
                <td class="text-right small">{{ $item->quantity }}</td>
                <td class="text-right small">
                    @if(!is_null($item->unit_price))
                        {{ number_format($item->unit_price, 2) }}
                    @else
                        —
                    @endif
                </td>
                <td class="text-right small">
                    @if(!is_null($item->total_amount))
                        {{ number_format($item->total_amount, 2) }}
                    @else
                        —
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p class="small muted" style="margin-top: 12px;">
        This document summarizes your bid as submitted through the asset disposal portal.
        It does not constitute an award or contract.
    </p>
</body>
</html>
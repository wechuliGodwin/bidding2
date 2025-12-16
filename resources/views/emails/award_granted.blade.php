<h2>Congratulations – Award Notification</h2>

<p>Dear {{ $bid->bidder_name }},</p>

<p>
    We are pleased to inform you that your bid has been <strong>awarded</strong>
    for the asset <strong>{{ $bid->asset->name }}</strong>.
</p>

<ul>
    <li><strong>Award Reference:</strong> {{ $bid->award_reference }}</li>
    <li><strong>Asset ID:</strong> {{ $bid->asset->id }}</li>
    <li><strong>Size:</strong> {{ $bid->asset->size ?? 'N/A' }}</li>
    <li><strong>Category:</strong> {{ $bid->asset->category ?? 'N/A' }}</li>
</ul>

<ul>
    <li><strong>Awarded Quantity:</strong> {{ $bid->awarded_quantity }}</li>
    <li><strong>Unit Price:</strong>
        @if(!is_null($bid->unit_price))
            Ksh {{ number_format($bid->unit_price, 2) }}
        @else
            N/A
        @endif
    </li>
    <li><strong>Estimated Total:</strong>
        @if(!is_null($bid->unit_price) && $bid->awarded_quantity)
            Ksh {{ number_format($bid->unit_price * $bid->awarded_quantity, 2) }}
        @else
            N/A
        @endif
    </li>
</ul>

<p>
    We have attached your official award letter (PDF). Our team will contact you with
    collection and payment instructions.
</p>

<p>Regards,<br>Asset Disposal Committee</p>

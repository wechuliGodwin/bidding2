<h2>New Bid Submitted</h2>

<p>
    A new bid has been submitted for the asset
    <strong>{{ $bid->asset->name }}</strong>.
</p>

<ul>
    <li><strong>Asset ID:</strong> {{ $bid->asset->id }}</li>
    <li><strong>Size:</strong> {{ $bid->asset->size ?? 'N/A' }}</li>
    <li><strong>Category:</strong> {{ $bid->asset->category ?? 'N/A' }}</li>
</ul>

<h3>Bidder Details</h3>
<ul>
    <li><strong>Name:</strong> {{ $bid->bidder_name }}</li>
    <li><strong>Email:</strong> {{ $bid->bidder_email }}</li>
    <li><strong>Phone:</strong> {{ $bid->bidder_phone ?? 'N/A' }}</li>
    <li><strong>Staff / Payroll No.:</strong> {{ $bid->staff_number ?? 'N/A' }}</li>
</ul>

<h3>Bid Details</h3>
<ul>
    <li><strong>Quantity:</strong> {{ $bid->quantity }}</li>
    <li><strong>Unit Price:</strong>
        @if(!is_null($bid->unit_price))
            Ksh {{ number_format($bid->unit_price, 2) }}
        @else
            N/A
        @endif
    </li>
    <li><strong>Total Amount:</strong>
        @if(!is_null($bid->total_amount))
            Ksh {{ number_format($bid->total_amount, 2) }}
        @else
            N/A
        @endif
    </li>
    <li><strong>Remarks:</strong> {{ $bid->remarks ?? 'N/A' }}</li>
    <li><strong>Submitted At:</strong> {{ $bid->created_at }}</li>
</ul>
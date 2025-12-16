@extends('layouts.app')

@section('title', 'Bid Summary ' . $bidSession->reference)

@section('content')
<div class="row">
    <div class="col-12 col-xl-8 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">
                    Bid Summary
                </div>
                <div class="page-header-subtitle">
                    Reference: {{ $bidSession->reference }}
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('bids.pdf', $bidSession) }}" class="btn btn-outline-primary btn-sm">
                    Download PDF
                </a>
                <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm">
                    Back to asset list
                </a>
            </div>
        </div>

        <div class="card card-elevated mb-3">
            <div class="card-body">
                <div class="row small">
                    <div class="col-md-6">
                        <div class="text-muted text-uppercase small fw-semibold mb-1">
                            Bidder Information
                        </div>
                        <dl class="row mb-0">
                            <dt class="col-4 text-muted">Name</dt>
                            <dd class="col-8">{{ $bidSession->bidder_name }}</dd>

                            <dt class="col-4 text-muted">Email</dt>
                            <dd class="col-8">{{ $bidSession->bidder_email }}</dd>

                            <dt class="col-4 text-muted">Phone</dt>
                            <dd class="col-8">{{ $bidSession->bidder_phone ?? '—' }}</dd>

                            <dt class="col-4 text-muted">Staff / Payroll No.</dt>
                            <dd class="col-8">{{ $bidSession->staff_number ?? '—' }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted text-uppercase small fw-semibold mb-1">
                            Bid Information
                        </div>
                        <dl class="row mb-0">
                            <dt class="col-4 text-muted">Reference</dt>
                            <dd class="col-8">{{ $bidSession->reference }}</dd>

                            <dt class="col-4 text-muted">Submitted</dt>
                            <dd class="col-8">{{ $bidSession->created_at }}</dd>

                            <dt class="col-4 text-muted">Total Amount</dt>
                            <dd class="col-8">
                                @if(!is_null($bidSession->total_amount))
                                    Ksh {{ number_format($bidSession->total_amount, 2) }}
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body p-3 p-md-4">
                <div class="fw-semibold text-secondary small text-uppercase mb-2">
                    Items in this Bid
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-sm">
                        <thead>
                        <tr>
                            <th>Asset</th>
                            <th>Size / Category</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Unit Price (Ksh)</th>
                            <th class="text-end">Line Total (Ksh)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($bidSession->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->asset->name }}</div>
                                    @if($item->remarks)
                                        <div class="small text-muted">
                                            {{ $item->remarks }}
                                        </div>
                                    @endif
                                </td>
                                <td class="small">
                                    <div>Size: {{ $item->asset->size ?? 'N/A' }}</div>
                                    <div class="text-muted">
                                        Category: {{ $item->asset->category ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="text-end small">{{ $item->quantity }}</td>
                                <td class="text-end small">
                                    @if(!is_null($item->unit_price))
                                        {{ number_format($item->unit_price, 2) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-end small">
                                    @if(!is_null($item->total_amount))
                                        {{ number_format($item->total_amount, 2) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No items recorded for this bid.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 small text-muted">
                    Thank you for your submission. The disposal committee will review your bid and
                    communicate the outcome.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
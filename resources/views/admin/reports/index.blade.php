@extends('layouts.app')

@section('title', 'Admin – Reports')

@section('content')
<div class="row">
    <div class="col-12 col-xl-11 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">Admin – Reports & Insights</div>
                <div class="page-header-subtitle">
                    Overview of bidding activity, totals, and category performance. Use date filters to focus on a period.
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card card-elevated mb-3">
            <div class="card-body py-3 py-md-4">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Date from</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Date to</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-primary btn-sm flex-grow-1" type="submit">Apply filters</button>
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.reports.index') }}">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Metric cards --}}
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Total bids</div>
                        <div class="display-6 fw-semibold">{{ number_format($metrics['total_bids']) }}</div>
                        <div class="text-muted small">Includes all individual line bids</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Bid sessions</div>
                        <div class="display-6 fw-semibold">{{ number_format($metrics['total_bid_sessions']) }}</div>
                        <div class="text-muted small">Grouped submissions (single or multi-item)</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Total amount (bids)</div>
                        <div class="display-6 fw-semibold">Ksh {{ number_format($metrics['sum_bid_amount'], 2) }}</div>
                        <div class="text-muted small">Sum of line totals where provided</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Unique bidders</div>
                        <div class="display-6 fw-semibold">{{ number_format($metrics['unique_bidders']) }}</div>
                        <div class="text-muted small">Distinct email/phone combinations</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="fw-semibold text-secondary small text-uppercase mb-2">Category breakdown</div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0 table-sm">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th class="text-end">Bids</th>
                                        <th class="text-end">Total (Ksh)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categoryBreakdown as $row)
                                        <tr>
                                            <td>{{ $row->category ?? 'Uncategorized' }}</td>
                                            <td class="text-end">{{ number_format($row->bids_count) }}</td>
                                            <td class="text-end">{{ number_format($row->total_amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted py-3">No data for the selected range.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="fw-semibold text-secondary small text-uppercase mb-2">Top assets by value</div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0 table-sm">
                                <thead>
                                    <tr>
                                        <th>Asset</th>
                                        <th class="text-end">Bids</th>
                                        <th class="text-end">Total (Ksh)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topAssets as $asset)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $asset->name }}</div>
                                                <div class="small text-muted">Category: {{ $asset->category ?? 'N/A' }} | ID: {{ $asset->id }}</div>
                                            </td>
                                            <td class="text-end">{{ number_format($asset->bids_count) }}</td>
                                            <td class="text-end">{{ number_format($asset->total_amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted py-3">No data for the selected range.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Winners / Results --}}
        <div class="card card-elevated mt-3">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-secondary small text-uppercase">Winners / Results</div>
                    <div class="text-muted small">Recent awards and summary</div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-2 h-100">
                            <div class="text-muted small text-uppercase fw-semibold">Awarded bids</div>
                            <div class="h3 fw-semibold mb-0">{{ number_format($awards['awarded_bids'] ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-2 h-100">
                            <div class="text-muted small text-uppercase fw-semibold">Units awarded</div>
                            <div class="h3 fw-semibold mb-0">{{ number_format($awards['awarded_units'] ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-2 h-100">
                            <div class="text-muted small text-uppercase fw-semibold">Awarded value</div>
                            <div class="h3 fw-semibold mb-0">Ksh {{ number_format($awards['awarded_value'] ?? 0, 2) }}</div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-sm">
                        <thead>
                            <tr>
                                <th>Asset</th>
                                <th>Winner</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                                <th>Ref</th>
                                <th>Decided</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($recentAwards ?? []) as $award)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ optional($award->asset)->name ?? 'Asset #'.$award->asset_id }}</div>
                                        <div class="small text-muted">ID: {{ $award->asset_id }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $award->bidder_name }}</div>
                                        <div class="small text-muted">{{ $award->bidder_email }}</div>
                                    </td>
                                    <td class="text-end">{{ number_format($award->awarded_quantity ?? 0) }}</td>
                                    <td class="text-end">
                                        @if(!is_null($award->unit_price))
                                            {{ number_format($award->unit_price, 2) }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if(!is_null($award->unit_price) && !is_null($award->awarded_quantity))
                                            {{ number_format($award->unit_price * $award->awarded_quantity, 2) }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="small">{{ $award->award_reference ?? '—' }}</td>
                                    <td class="small text-muted">{{ $award->decided_at }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-3">No awards found for the selected range.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-elevated mt-3">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-secondary small text-uppercase">Recent bid sessions</div>
                    <div class="text-muted small">Latest 10 submissions</div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-sm">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Bidder</th>
                                <th class="text-end">Items</th>
                                <th class="text-end">Total (Ksh)</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSessions as $session)
                                <tr>
                                    <td class="fw-semibold">{{ $session->reference }}</td>
                                    <td>
                                        <div>{{ $session->bidder_name }}</div>
                                        <div class="small text-muted">{{ $session->bidder_email }}</div>
                                    </td>
                                    <td class="text-end">{{ $session->items_count }}</td>
                                    <td class="text-end">
                                        @if(!is_null($session->total_amount))
                                            {{ number_format($session->total_amount, 2) }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $session->created_at }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">No submissions found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

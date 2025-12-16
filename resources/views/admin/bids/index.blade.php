@extends('layouts.app')

@section('title', 'Admin – Bids')

@section('content')
<div class="row">
    <div class="col-12 col-xl-11 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">Admin – All Bids</div>
                <div class="page-header-subtitle">Review every submitted bid with quick stats.</div>
            </div>
        </div>

        {{-- Metrics --}}
        <div class="row g-3 mb-2">
            <div class="col-md-4">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Total bids</div>
                        <div class="display-6 fw-semibold">{{ number_format($metrics['total_bids']) }}</div>
                        <div class="text-muted small">All individual line bids</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Sum of totals</div>
                        <div class="display-6 fw-semibold">Ksh {{ number_format($metrics['sum_amount'], 2) }}</div>
                        <div class="text-muted small">Where total amount was provided</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold">Unique bidders</div>
                        <div class="display-6 fw-semibold">{{ number_format($metrics['unique_bidders']) }}</div>
                        <div class="text-muted small">Distinct email/phone combinations</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-secondary small text-uppercase">Bids</div>
                    <div class="text-muted small">Page {{ $bids->currentPage() }} of {{ $bids->lastPage() }}</div>
                </div>

                {{-- Search and Filters --}}
                <form method="GET" action="{{ route('admin.bids.index') }}" class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Asset</label>
                            <select name="asset_id" class="form-select form-select-sm">
                                <option value="">All Assets</option>
                                @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" {{ request('asset_id') == $asset->id ? 'selected' : '' }}>
                                    {{ $asset->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Status</option>
                                <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received</option>
                                <option value="shortlisted" {{ request('status') === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                <option value="awarded" {{ request('status') === 'awarded' ? 'selected' : '' }}>Awarded</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Bidder Name</label>
                            <input type="text" name="bidder_name" class="form-control form-control-sm" placeholder="Search by name" value="{{ request('bidder_name') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Bidder Email</label>
                            <input type="text" name="bidder_email" class="form-control form-control-sm" placeholder="Search by email" value="{{ request('bidder_email') }}">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                        </div>
                    </div>
                    @if(request()->hasAny(['asset_id', 'status', 'bidder_name', 'bidder_email']))
                    <div class="mt-2">
                        <a href="{{ route('admin.bids.index') }}" class="btn btn-sm btn-outline-secondary">Clear Filters</a>
                    </div>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Asset</th>
                                <th>Bidder</th>
                                <th>Status</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                                <th>Submitted</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bids as $bid)
                            <tr>
                                <td class="text-muted small">{{ $bid->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $bid->asset->name ?? 'N/A' }}</div>
                                    <div class="small text-muted">ID: {{ $bid->asset->id ?? '—' }}</div>
                                </td>
                                <td class="small">
                                    <div>{{ $bid->bidder_name }}</div>
                                    <div class="text-muted">{{ $bid->bidder_email }}</div>
                                    @if($bid->bidder_phone)
                                    <div class="text-muted">{{ $bid->bidder_phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                    $statusColors = [
                                    'received' => 'bg-secondary',
                                    'shortlisted' => 'bg-info',
                                    'awarded' => 'bg-success',
                                    'rejected' => 'bg-danger'
                                    ];
                                    $status = $bid->status ?? 'received';
                                    $color = $statusColors[$status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $color }} text-white small">{{ ucfirst($status) }}</span>
                                </td>
                                <td class="text-end small">{{ $bid->quantity }}</td>
                                <td class="text-end small">
                                    @if(!is_null($bid->unit_price))
                                    Ksh {{ number_format($bid->unit_price, 2) }}
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-end small">
                                    @if(!is_null($bid->total_amount))
                                    Ksh {{ number_format($bid->total_amount, 2) }}
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $bid->created_at }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.bids.show', $bid) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No bids found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $bids->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
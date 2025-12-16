@extends('layouts.app')

@section('title', 'Admin – Asset ' . $asset->id)

@section('content')
<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">
                    Asset #{{ $asset->id }} – {{ $asset->name }}
                </div>
                <div class="page-header-subtitle">
                    Full details and list of all bids submitted for this asset.
                </div>
            </div>
            <div>
                <a href="{{ route('admin.assets.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    ← Back to assets
                </a>
            </div>
        </div>

        {{-- Asset summary --}}
        <div class="card card-elevated mb-3">
            <div class="card-body">
                <div class="row small">
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small fw-semibold mb-1">
                            Asset Info
                        </div>
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">ID</dt>
                            <dd class="col-7">{{ $asset->id }}</dd>

                            <dt class="col-5 text-muted">Name</dt>
                            <dd class="col-7">{{ $asset->name }}</dd>

                            <dt class="col-5 text-muted">Size</dt>
                            <dd class="col-7">{{ $asset->size ?? 'N/A' }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small fw-semibold mb-1">
                            Classification
                        </div>
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">Category</dt>
                            <dd class="col-7">
                                @if($asset->category)
                                    <span class="badge rounded-pill bg-light text-dark border badge-category">
                                        {{ $asset->category }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </dd>

                            <dt class="col-5 text-muted">Quantity</dt>
                            <dd class="col-7">{{ $asset->quantity }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small fw-semibold mb-1">
                            Bidding Summary
                        </div>
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">Total bids</dt>
                            <dd class="col-7">{{ $asset->bids->count() }}</dd>

                            <dt class="col-5 text-muted">Last bid</dt>
                            <dd class="col-7">
                                @if($asset->bids->count())
                                    {{ $asset->bids->max('created_at') }}
                                @else
                                    <span class="text-muted">No bids yet</span>
                                @endif
                            </dd>
                            <dt class="col-5 text-muted">Awarded quantity</dt>
                            <dd class="col-7">
                                {{ $asset->bids->where('status', 'awarded')->sum('awarded_quantity') ?? 0 }} / {{ $asset->quantity }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bids table --}}
        <div class="card card-elevated">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-secondary small text-uppercase">
                        Bids for this asset
                    </div>
                    <div class="text-muted small">
                        {{ $asset->bids->count() }} bids found
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-sm">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Bidder</th>
                            <th>Contact</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($asset->bids as $bid)
                            <tr>
                                <td class="text-muted small">{{ $bid->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $bid->bidder_name }}</div>
                                    @if($bid->remarks)
                                        <div class="small text-muted" style="max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $bid->remarks }}
                                        </div>
                                    @endif
                                </td>
                                <td class="small">
                                    <div>{{ $bid->bidder_email }}</div>
                                    @if($bid->bidder_phone)
                                        <div class="text-muted">{{ $bid->bidder_phone }}</div>
                                    @endif
                                </td>
                                <td class="text-end small">
                                    {{ $bid->quantity }}
                                </td>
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
                                <td class="small">
                                    @php
                                        $status = $bid->status ?? 'received';
                                        $badgeMap = [
                                            'received' => 'bg-light text-muted border',
                                            'shortlisted' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                            'awarded' => 'bg-success-subtle text-success border border-success-subtle',
                                            'rejected' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        ];
                                    @endphp
                                    <span class="badge {{ $badgeMap[$status] ?? 'bg-light text-muted border' }}">
                                        {{ ucfirst($status) }}
                                        @if($status === 'awarded' && $bid->awarded_quantity)
                                            ({{ $bid->awarded_quantity }})
                                        @endif
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ $bid->created_at }}
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.bids.updateStatus', $bid) }}" method="POST" class="d-inline-flex align-items-center gap-1">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" style="width: 130px">
                                            <option value="received" {{ ($bid->status ?? 'received') === 'received' ? 'selected' : '' }}>Received</option>
                                            <option value="shortlisted" {{ ($bid->status ?? '') === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                            <option value="awarded" {{ ($bid->status ?? '') === 'awarded' ? 'selected' : '' }}>Awarded</option>
                                            <option value="rejected" {{ ($bid->status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                        <input type="number" min="1" name="awarded_quantity" class="form-control form-control-sm" placeholder="Qty" value="{{ $bid->awarded_quantity }}" style="width: 90px">
                                        <button class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No bids have been submitted for this asset yet.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 small text-muted">
                    Use this view to support evaluation and recommendation by the disposal committee.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
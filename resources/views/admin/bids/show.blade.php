@extends('layouts.app')

@section('title', 'Admin - Bid ' . $bid->id)

@section('content')
<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">Bid #{{ $bid->id }}</div>
                <div class="page-header-subtitle">Full details for this submission.</div>
            </div>
            <div>
                <a href="{{ route('admin.bids.index') }}" class="btn btn-outline-secondary btn-sm">← Back to all bids</a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="fw-semibold text-secondary small text-uppercase mb-2">Bidder & Submission</div>
                        <dl class="row mb-0 small">
                            <dt class="col-4 text-muted">Bidder</dt>
                            <dd class="col-8">{{ $bid->bidder_name }}</dd>

                            <dt class="col-4 text-muted">Email</dt>
                            <dd class="col-8">{{ $bid->bidder_email }}</dd>

                            <dt class="col-4 text-muted">Phone</dt>
                            <dd class="col-8">{{ $bid->bidder_phone ?? '—' }}</dd>

                            <dt class="col-4 text-muted">Staff / Payroll</dt>
                            <dd class="col-8">{{ $bid->staff_number ?? '—' }}</dd>

                            <dt class="col-4 text-muted">Submitted</dt>
                            <dd class="col-8">{{ $bid->created_at }}</dd>
                        </dl>

                        <hr class="my-3">

                        <div class="fw-semibold text-secondary small text-uppercase mb-2">Bid Values & Status</div>
                        <dl class="row mb-0 small">
                            <dt class="col-4 text-muted">Quantity</dt>
                            <dd class="col-8">{{ $bid->quantity }}</dd>

                            <dt class="col-4 text-muted">Unit price</dt>
                            <dd class="col-8">
                                @if(!is_null($bid->unit_price))
                                Ksh {{ number_format($bid->unit_price, 2) }}
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </dd>

                            <dt class="col-4 text-muted">Total amount</dt>
                            <dd class="col-8">
                                @if(!is_null($bid->total_amount))
                                Ksh {{ number_format($bid->total_amount, 2) }}
                                @else
                                <span class="text-muted">——</span>
                                @endif
                            </dd>

                            <dt class="col-4 text-muted">Remarks</dt>
                            <dd class="col-8">{{ $bid->remarks ?? '—' }}</dd>

                            <dt class="col-4 text-muted">Status</dt>
                            <dd class="col-8">
                                <form action="{{ route('admin.bids.updateStatus', $bid) }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" style="max-width: 160px">
                                        <option value="received" {{ ($bid->status ?? 'received') === 'received' ? 'selected' : '' }}>Received</option>
                                        <option value="shortlisted" {{ ($bid->status ?? '') === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                        <option value="awarded" {{ ($bid->status ?? '') === 'awarded' ? 'selected' : '' }}>Awarded</option>
                                        <option value="rejected" {{ ($bid->status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary">Save</button>
                                </form>
                                @if($bid->award_reference)
                                <div class="small text-muted mt-1">Ref: {{ $bid->award_reference }} • Decided: {{ $bid->decided_at }}</div>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card card-elevated h-100">
                    <div class="card-body">
                        <div class="fw-semibold text-secondary small text-uppercase mb-2">Asset</div>
                        @if($bid->asset)
                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Asset ID</dt>
                            <dd class="col-7">{{ $bid->asset->id }}</dd>

                            <dt class="col-5 text-muted">Name</dt>
                            <dd class="col-7">{{ $bid->asset->name }}</dd>

                            <dt class="col-5 text-muted">Size</dt>
                            <dd class="col-7">{{ $bid->asset->size ?? 'N/A' }}</dd>

                            <dt class="col-5 text-muted">Category</dt>
                            <dd class="col-7">
                                @if($bid->asset->category)
                                <span class="badge rounded-pill bg-light text-dark border badge-category">{{ $bid->asset->category }}</span>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </dd>

                            <dt class="col-5 text-muted">Total quantity</dt>
                            <dd class="col-7">{{ $bid->asset->quantity }}</dd>
                        </dl>
                        @else
                        <div class="text-muted">Asset record not available.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Bid for ' . $asset->name)

@section('content')
<div class="row">
    <div class="col-12 col-xl-9 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">
                    Bid for: {{ $asset->name }}
                </div>
                <div class="page-header-subtitle">
                    Submit your bid for this asset. Multiple bids may be received
                    and evaluated by the disposal committee.
                </div>
            </div>
            <div>
                <a href="{{ route('assets.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    ← Back to asset list
                </a>
            </div>
        </div>

        <div class="row g-3">
            {{-- Asset details --}}
            <div class="col-12 col-lg-4">
                <div class="card card-elevated h-100">
                    <div class="card-header border-0 pb-0 bg-transparent">
                        <div class="small text-uppercase text-muted fw-semibold">
                            Asset Details
                        </div>
                    </div>
                    <div class="card-body pt-3 pb-3">
                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Asset ID</dt>
                            <dd class="col-7">{{ $asset->id }}</dd>

                            <dt class="col-5 text-muted">Name</dt>
                            <dd class="col-7">{{ $asset->name }}</dd>

                            <dt class="col-5 text-muted">Size</dt>
                            <dd class="col-7">
                                {{ $asset->size ?? 'N/A' }}
                            </dd>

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

                            <dt class="col-5 text-muted">Total Quantity</dt>
                            <dd class="col-7">
                                <span class="fw-semibold">{{ $asset->quantity }}</span>
                            </dd>
                        </dl>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0 small text-muted">
                        Bids do not automatically reserve or reduce stock. Final allocation
                        will be communicated after evaluation.
                    </div>
                </div>
            </div>

            {{-- Bid form --}}
            <div class="col-12 col-lg-8">
                <div class="card card-elevated">
                    <div class="card-header border-0 bg-transparent">
                        <div class="small text-uppercase text-muted fw-semibold">
                            Bid Submission (Single Item)
                        </div>
                    </div>
                    <div class="card-body pt-3 pb-3">
                        <form method="POST" action="{{ route('assets.bids.store', $asset) }}">
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="bidder_name" class="form-control"
                                           value="{{ old('bidder_name') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="bidder_email" class="form-control"
                                           value="{{ old('bidder_email') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">
                                        Staff / Payroll Number
                                    </label>
                                    <input type="text" name="staff_number" class="form-control"
                                           value="{{ old('staff_number') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">
                                        Phone <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="bidder_phone" class="form-control"
                                           value="{{ old('bidder_phone') }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">
                                        Unit Price (optional)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">Ksh</span>
                                        <input type="number" step="0.01" min="0"
                                               name="unit_price" class="form-control"
                                               value="{{ old('unit_price') }}">
                                    </div>
                                    <!-- <div class="form-text small">
                                        Leave blank if you are proposing a lump sum in the remarks.
                                    </div> -->
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">
                                        Quantity <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" min="1" name="quantity" class="form-control"
                                           value="{{ old('quantity', 1) }}" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold">
                                        Remarks / Special Conditions
                                    </label>
                                    <textarea name="remarks" class="form-control" rows="3"
                                              placeholder="E.g. preferred collection date, lump sum offer, or any other details.">{{ old('remarks') }}</textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="small text-muted">
                                    After submission, you will see a summary page and can download a PDF copy.
                                </div>
                                <button class="btn btn-primary">
                                    Submit Bid
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-3 small text-muted">
                    Note: Multiple bids may be submitted by different bidders for the same asset.
                    Submission of a bid does not guarantee award.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
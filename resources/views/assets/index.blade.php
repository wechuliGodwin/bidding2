@extends('layouts.app')

@section('title', 'Public Bidding')

@section('content')
@php
    $hasSearch = request('q') || request('category');
@endphp

<div class="row">
    <div class="col-12 col-lg-10 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="page-header-title">
                    Assets for Disposal – December 2025
                </div>
                <div class="page-header-subtitle">
                    Review the list of assets and place a bid for any item of interest.
                    Multiple bids may be submitted for each asset.
                </div>
            </div>
            <div class="d-flex gap-2">
                {{-- Multi-item bid entry point --}}
                <a href="{{ route('bids.create') }}" class="btn btn-primary btn-sm">
                    Submit bid for multiple items
                </a>
            </div>
        </div>

        {{-- Search + filter --}}
        <div class="card card-elevated mt-2 mb-3">
            <div class="card-body py-3 px-3 px-md-4">
                <form method="GET" action="{{ route('assets.index') }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">
                                Search by name or size
                            </label>
                            <input
                                type="text"
                                name="q"
                                class="form-control form-control-sm"
                                placeholder="e.g. wooden door, cabinet, 72 x 22"
                                value="{{ request('q') }}"
                            >
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">
                                Category
                            </label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="">All categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}"
                                        {{ request('category') === $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <div class="flex-grow-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                    Search
                                </button>
                            </div>
                            @if($hasSearch)
                                <div>
                                    <a href="{{ route('assets.index') }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        Reset
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
                @if($hasSearch)
                    <div class="small text-muted mt-2">
                        Showing results for:
                        @if(request('q'))
                            <strong>“{{ request('q') }}”</strong>
                        @endif
                        @if(request('category'))
                            in <strong>{{ request('category') }}</strong>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-secondary small text-uppercase">
                        Asset Catalogue
                    </div>
                    <div class="text-muted small">
                        Showing page {{ $assets->currentPage() }} of {{ $assets->lastPage() }}
                        • {{ $assets->total() }} total
                        @if($hasSearch)
                            (filtered)
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Asset</th>
                            <th>Size</th>
                            <th class="text-center">Category</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($assets as $asset)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $asset->name }}</div>
                                    @if($asset->description)
                                        <div class="small text-muted">
                                            {{ $asset->description }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="small text-muted">
                                        {{ $asset->size ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($asset->category)
                                        <span class="badge rounded-pill bg-light text-dark border badge-category">
                                            {{ $asset->category }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <span class="fw-semibold">{{ $asset->quantity }}</span>
                                </td>
                                <td class="text-end">
                                    {{-- Single-asset bid (still supported) --}}
                                    <a href="{{ route('assets.show', $asset) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Bid this item
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No assets found matching your search.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        {{ $assets->links('pagination::bootstrap-5') }}
                    </div>
                    <div class="small text-muted">
                    Note: Quantities are for reference only. Bids do not automatically reserve or
                    reduce stock; final allocation will be done by the disposal committee.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
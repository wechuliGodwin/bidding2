@extends('layouts.app')

@section('title', 'Admin – Assets')

@section('content')
<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">
                    Admin – Assets Overview
                </div>
                <div class="page-header-subtitle">
                    Review all assets included in the disposal exercise and their bid activity.
                </div>
            </div>
            <div>
                <a href="{{ route('admin.assets.create') }}" class="btn btn-primary btn-sm">+ Add Asset</a>
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-secondary small text-uppercase">
                        Assets
                    </div>
                    <div class="text-muted small">
                        {{ $assets->total() }} total assets
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Asset</th>
                            <th>Category</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Bids</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($assets as $asset)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $asset->name }}</div>
                                    <div class="small text-muted">
                                        Size: {{ $asset->size ?? 'N/A' }} | ID: {{ $asset->id }}
                                    </div>
                                </td>
                                <td>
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
                                    @if($asset->bids_count > 0)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            {{ $asset->bids_count }} bids
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">
                                            0 bids
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        <a href="{{ route('admin.assets.edit', $asset) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="{{ route('admin.assets.destroy', $asset) }}" method="POST" onsubmit="return confirm('Delete this asset? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No assets found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $assets->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
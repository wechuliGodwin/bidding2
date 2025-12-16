@extends('layouts.app')

@section('title', 'Admin – Edit Asset ' . $asset->id)

@section('content')
<div class="row">
    <div class="col-12 col-xl-8 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">Edit Asset #{{ $asset->id }}</div>
                <div class="page-header-subtitle">Update information for this asset.</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-outline-secondary btn-sm">← Back to asset</a>
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.assets.update', $asset) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $asset->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Size</label>
                            <input type="text" name="size" value="{{ old('size', $asset->size) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" min="0" value="{{ old('quantity', $asset->quantity) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Category</label>
                            <input type="text" name="category" value="{{ old('category', $asset->category) }}" class="form-control">
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $asset->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Description</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $asset->description) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

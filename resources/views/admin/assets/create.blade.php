@extends('layouts.app')

@section('title', 'Admin – Create Asset')

@section('content')
<div class="row">
    <div class="col-12 col-xl-8 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">Create Asset</div>
                <div class="page-header-subtitle">Add a new asset to the disposal catalogue.</div>
            </div>
            <div>
                <a href="{{ route('admin.assets.index') }}" class="btn btn-outline-secondary btn-sm">← Back to assets</a>
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.assets.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Size</label>
                            <input type="text" name="size" value="{{ old('size') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" min="0" value="{{ old('quantity', 0) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Category</label>
                            <input type="text" name="category" value="{{ old('category') }}" class="form-control">
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Description</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary">Create Asset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

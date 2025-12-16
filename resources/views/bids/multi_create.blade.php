@extends('layouts.app')

@section('title', 'Submit Bid (Multiple Items)')

@section('content')
<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="page-header-title">
                    Submit Bid – Multiple Items
                </div>
                <div class="page-header-subtitle">
                    Add one or more assets to your bid. All selected items will be submitted together.
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm">
                    ← Back to asset list
                </a>
            </div>
        </div>

        <div class="card card-elevated">
            <div class="card-body p-3 p-md-4">
                <form method="POST" action="{{ route('bids.store') }}" id="multiBidForm">
                    @csrf

                    {{-- Bidder information --}}
                    <div class="mb-4">
                        <div class="small text-uppercase text-muted fw-semibold mb-2">
                            Bidder Information
                        </div>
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
                                    Phone (optional)
                                </label>
                                <input type="text" name="bidder_phone" class="form-control"
                                       value="{{ old('bidder_phone') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Items --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="small text-uppercase text-muted fw-semibold">
                                Items in this Bid
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                                + Add another item
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="itemsTable">
                                <thead>
                                <tr>
                                    <th style="width: 35%">Asset</th>
                                    <th style="width: 15%">Quantity</th>
                                    <th style="width: 20%">Unit Price (Ksh)</th>
                                    <th style="width: 20%">Line Total (Ksh)</th>
                                    <th style="width: 10%"></th>
                                </tr>
                                </thead>
                                <tbody>
                                {{-- Template row (cloned by JS) --}}
                                <tr class="item-row d-none" id="itemRowTemplate">
                                    <td>
                                        <select class="form-select form-select-sm asset-select"
                                                name="__NAME__asset_id">
                                            <option value="">Select asset...</option>
                                            @foreach($assets as $asset)
                                                <option value="{{ $asset->id }}">
                                                    {{ $asset->name }} (Qty: {{ $asset->quantity }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" min="1" class="form-control form-control-sm quantity-input"
                                               name="__NAME__quantity" value="1">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0"
                                               class="form-control form-control-sm unit-price-input"
                                               name="__NAME__unit_price">
                                    </td>
                                    <td>
                                        <input type="text"
                                               class="form-control form-control-sm line-total-input"
                                               readonly>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn">
                                            ✕
                                        </button>
                                    </td>
                                </tr>

                                {{-- Initial rows (from old input or default) --}}
                                @php $oldItems = old('items', [[]]); @endphp
                                @if(!empty($oldItems) && is_array($oldItems) && isset($oldItems[0]['asset_id']))
                                    @foreach($oldItems as $index => $oldItem)
                                        <tr class="item-row">
                                            <td>
                                                <select class="form-select form-select-sm asset-select"
                                                        name="items[{{ $index }}][asset_id]" required>
                                                    <option value="">Select asset...</option>
                                                    @foreach($assets as $asset)
                                                        <option value="{{ $asset->id }}"
                                                            {{ (int)($oldItem['asset_id'] ?? 0) === $asset->id ? 'selected' : '' }}>
                                                            {{ $asset->name }} (Qty: {{ $asset->quantity }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" min="1"
                                                       class="form-control form-control-sm quantity-input"
                                                       name="items[{{ $index }}][quantity]"
                                                       value="{{ $oldItem['quantity'] ?? 1 }}" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                       class="form-control form-control-sm unit-price-input"
                                                       name="items[{{ $index }}][unit_price]"
                                                       value="{{ $oldItem['unit_price'] ?? '' }}">
                                            </td>
                                            <td>
                                                <input type="text"
                                                       class="form-control form-control-sm line-total-input"
                                                       readonly>
                                            </td>
                                            <td class="text-end">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger remove-item-btn">
                                                    ✕
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr class="item-row">
                                        <td>
                                            <select class="form-select form-select-sm asset-select"
                                                    name="items[0][asset_id]" required>
                                                <option value="">Select asset...</option>
                                                @foreach($assets as $asset)
                                                    <option value="{{ $asset->id }}">
                                                        {{ $asset->name }} (Qty: {{ $asset->quantity }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" min="1"
                                                   class="form-control form-control-sm quantity-input"
                                                   name="items[0][quantity]" value="1" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0"
                                                   class="form-control form-control-sm unit-price-input"
                                                   name="items[0][unit_price]">
                                        </td>
                                        <td>
                                            <input type="text"
                                                   class="form-control form-control-sm line-total-input"
                                                   readonly>
                                        </td>
                                        <td class="text-end">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger remove-item-btn">
                                                ✕
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end small text-muted">
                                        Total estimated amount (Ksh)
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm"
                                               id="grandTotal" readonly>
                                    </th>
                                    <th></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="small text-muted">
                            You will see a summary of your bid and can download a PDF copy after submission.
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Submit Bid
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        let itemIndex = {{ !empty($oldItems) && is_array($oldItems) && isset($oldItems[0]['asset_id']) ? count($oldItems) : 1 }};

        const addItemBtn = document.getElementById('addItemBtn');
        const itemsTableBody = document.querySelector('#itemsTable tbody');
        const templateRow = document.getElementById('itemRowTemplate');
        const grandTotalInput = document.getElementById('grandTotal');

        function recalcTotals() {
            let grand = 0;
            document.querySelectorAll('.item-row').forEach(function (row) {
                if (row.classList.contains('d-none')) return;

                const qtyInput = row.querySelector('.quantity-input');
                const priceInput = row.querySelector('.unit-price-input');
                const lineTotalInput = row.querySelector('.line-total-input');

                if (!qtyInput || !priceInput || !lineTotalInput) return;

                const qty = parseFloat(qtyInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const total = qty * price;

                if (price > 0 && qty > 0) {
                    lineTotalInput.value = total.toFixed(2);
                    grand += total;
                } else {
                    lineTotalInput.value = '';
                }
            });

            grandTotalInput.value = grand > 0 ? grand.toFixed(2) : '';
        }

        function attachRowEvents(row) {
            const qtyInput = row.querySelector('.quantity-input');
            const priceInput = row.querySelector('.unit-price-input');
            const removeBtn = row.querySelector('.remove-item-btn');

            if (qtyInput) {
                qtyInput.addEventListener('input', recalcTotals);
            }
            if (priceInput) {
                priceInput.addEventListener('input', recalcTotals);
            }
            if (removeBtn) {
                removeBtn.addEventListener('click', function () {
                    if (document.querySelectorAll('.item-row:not(.d-none)').length > 1) {
                        row.remove();
                        recalcTotals();
                    }
                });
            }
        }

        // Initialize existing visible rows
        document.querySelectorAll('.item-row').forEach(function (row) {
            if (!row.classList.contains('d-none')) {
                attachRowEvents(row);
            }
        });

        addItemBtn.addEventListener('click', function () {
            const clone = templateRow.cloneNode(true);
            clone.id = '';
            clone.classList.remove('d-none');

            // Update name attributes
            clone.querySelectorAll('select, input').forEach(function (el) {
                if (!el.name) return;

                // Replace __NAME__ with items[index][field]
                let name = el.name.replace('__NAME__', 'items[' + itemIndex + '][');
                if (!name.endsWith(']')) {
                    name = name + ']';
                }
                el.name = name;
            });

            itemsTableBody.appendChild(clone);
            attachRowEvents(clone);
            itemIndex++;
        });

        recalcTotals();
    })();
</script>
@endsection
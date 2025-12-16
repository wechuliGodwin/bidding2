<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bid;
use Illuminate\Http\Request;

class BidAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Bid::with('asset');

        // Search by asset
        if ($request->filled('asset_id')) {
            $query->where('asset_id', $request->asset_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by bidder name
        if ($request->filled('bidder_name')) {
            $query->where('bidder_name', 'like', '%' . $request->bidder_name . '%');
        }

        // Search by bidder email
        if ($request->filled('bidder_email')) {
            $query->where('bidder_email', 'like', '%' . $request->bidder_email . '%');
        }

        $bids = $query->orderByDesc('created_at')
            ->paginate(50)
            ->withQueryString();

        $metrics = [
            'total_bids' => Bid::count(),
            'sum_amount' => Bid::sum('total_amount'),
            'unique_bidders' => Bid::select('bidder_email', 'bidder_phone')->distinct()->count(),
        ];

        // Get all assets for the filter dropdown
        $assets = \App\Models\Asset::orderBy('name')->get();

        return view('admin.bids.index', compact('bids', 'metrics', 'assets'));
    }

    public function show(Bid $bid)
    {
        $bid->load('asset');
        return view('admin.bids.show', compact('bid'));
    }

    public function updateStatus(Request $request, Bid $bid)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:received,shortlisted,awarded,rejected',
            'decision_notes' => 'nullable|string',
        ]);

        $bid->status = $validated['status'];
        $bid->decision_notes = $validated['decision_notes'] ?? null;
        $bid->decided_at = now();
        if ($bid->status === Bid::STATUS_AWARDED && !$bid->award_reference) {
            $bid->award_reference = 'AWD-' . now()->format('Ymd-His') . '-' . mt_rand(100, 999);
        }
        $bid->save();

        return redirect()->route('admin.bids.show', $bid)->with('success', 'Bid status updated successfully.');
    }
}

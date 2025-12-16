<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Bid;
use App\Mail\AwardGranted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use PDF;

class AssetAdminController extends Controller
{
    public function index()
    {
        $assets = Asset::withCount('bids')
            ->orderBy('id')
            ->paginate(50);

        return view('admin.assets.index', compact('assets'));
    }

    public function create()
    {
        return view('admin.assets.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'size' => 'nullable|string|max:255',
            'quantity' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $asset = Asset::create(array_merge($validated, [
            'is_active' => (bool)($validated['is_active'] ?? true),
        ]));

        return redirect()->route('admin.assets.show', $asset)
            ->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $asset->load('bids');
        return view('admin.assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('admin.assets.edit', compact('asset'));
    }

    public function update(Asset $asset)
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'size' => 'nullable|string|max:255',
            'quantity' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $asset->update(array_merge($validated, [
            'is_active' => (bool)($validated['is_active'] ?? $asset->is_active),
        ]));

        return redirect()->route('admin.assets.show', $asset)
            ->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('admin.assets.index')
            ->with('success', 'Asset deleted successfully.');
    }

    public function suggestWinners(Asset $asset)
    {
        $asset->load('bids');

        $alreadyAwarded = $asset->bids
            ->where('status', Bid::STATUS_AWARDED)
            ->sum('awarded_quantity');
        $remaining = max(0, (int)$asset->quantity - (int)$alreadyAwarded);

        if ($remaining <= 0) {
            return back()->with('success', 'No remaining quantity to award.');
        }

        // Order candidates by highest unit price (nulls last), then earliest submission
        $candidates = Bid::where('asset_id', $asset->id)
            ->where(function($q){
                $q->whereNull('status')->orWhereIn('status', [Bid::STATUS_RECEIVED, Bid::STATUS_SHORTLISTED]);
            })
            ->orderByRaw('unit_price IS NULL, unit_price DESC')
            ->orderBy('created_at')
            ->get();

        if ($candidates->isEmpty()) {
            return back()->with('success', 'No candidate bids available to suggest.');
        }

        $awardedNow = collect();

        DB::transaction(function () use ($asset, $candidates, &$remaining, $awardedNow) {
            foreach ($candidates as $bid) {
                if ($remaining <= 0) break;
                $qtyRequested = (int)$bid->quantity;
                $unitPrice = $bid->unit_price ?? 0;
                if ($qtyRequested <= 0 || $unitPrice <= 0) {
                    continue; // skip bids without a price or invalid qty
                }

                $allocate = min($remaining, $qtyRequested);
                if ($allocate <= 0) continue;

                $bid->status = Bid::STATUS_AWARDED;
                $bid->awarded_quantity = $allocate;
                $bid->decided_at = now();
                if (!$bid->award_reference) {
                    $bid->award_reference = 'AWD-' . now()->format('Ymd-His') . '-' . mt_rand(100, 999);
                }
                $bid->decision_notes = trim(($bid->decision_notes ? $bid->decision_notes.' ' : '') . '[Auto-suggest awarded]');
                $bid->save();

                $awardedNow->push($bid);
                $remaining -= $allocate;
                if ($remaining <= 0) break;
            }
        });

        // Send notifications with PDF letters for the newly awarded bids
        foreach ($awardedNow as $awardedBid) {
            try {
                Mail::to($awardedBid->bidder_email)
                    ->send(new AwardGranted($awardedBid));
            } catch (\Throwable $e) {
                // ignore mail errors for now; admin can resend later
            }
        }

        $count = $awardedNow->count();
        return back()->with('success', $count > 0
            ? ("Suggested and marked $count winner" . ($count === 1 ? '' : 's') . '.')
            : 'No winners suggested (insufficient remaining quantity or no priced bids).');
    }
}
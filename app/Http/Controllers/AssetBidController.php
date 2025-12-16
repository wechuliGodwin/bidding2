<?php

namespace App\Http\Controllers;

use App\Mail\NewBidSubmitted;
use App\Models\Asset;
use App\Models\Bid;
use App\Models\BidSession;
use App\Models\BidSessionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AssetBidController extends Controller
{
    /**
     * Public homepage: list all assets, with search and category filter.
     */
    public function index(Request $request)
    {
        $query = Asset::where('is_active', true);

        // Simple search by name or size
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('size', 'like', '%' . $search . '%');
            });
        }

        // Optional category filter
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $assets = $query
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = Asset::whereNotNull('category')
            ->where('is_active', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('assets.index', compact('assets', 'categories'));
    }

    /**
     * Single asset page with single-item bid form.
     */
    public function show(Asset $asset)
    {
        return view('assets.show', compact('asset'));
    }

    /**
     * Handle single-item bid submission for one asset.
     * Now also creates a BidSession + BidSessionItem so we can show a summary + PDF.
     */
    public function storeBid(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'bidder_name'  => 'required|string|max:255',
            'bidder_email' => 'required|email|max:255',
            'bidder_phone' => 'required|string|max:50',   // phone REQUIRED
            'staff_number' => 'nullable|string|max:50',
            'unit_price'   => 'nullable|numeric|min:0',
            'quantity'     => 'required|integer|min:1',
            'remarks'      => 'nullable|string|max:2000',
        ]);

        // 1) Create Bid (existing admin views depend on this)
        $bid = new Bid();
        $bid->asset_id     = $asset->id;
        $bid->bidder_name  = $validated['bidder_name'];
        $bid->bidder_email = $validated['bidder_email'];
        $bid->bidder_phone = $validated['bidder_phone'];
        $bid->staff_number = $validated['staff_number'] ?? null;
        $bid->unit_price   = $validated['unit_price'] ?? null;
        $bid->quantity     = $validated['quantity'];
        $bid->remarks      = $validated['remarks'] ?? null;
        $bid->save();

        // 2) Create a BidSession representing this single-item submission
        $session = new BidSession();
        $session->bidder_name  = $validated['bidder_name'];
        $session->bidder_email = $validated['bidder_email'];
        $session->bidder_phone = $validated['bidder_phone'];
        $session->staff_number = $validated['staff_number'] ?? null;
        $session->reference    = 'BID-' . now()->format('Ymd-His') . '-' . mt_rand(100, 999);
        $session->total_amount = null; // computed below
        $session->save();

        $item = new BidSessionItem();
        $item->bid_session_id = $session->id;
        $item->asset_id       = $asset->id;
        $item->quantity       = $validated['quantity'];
        $item->unit_price     = $validated['unit_price'] ?? null;
        // total_amount auto-calculated in BidSessionItem::saving
        $item->remarks        = $validated['remarks'] ?? null;
        $item->save();

        $session->load('items');

        // Sum total for session
        $total = $session->items->whereNotNull('total_amount')->sum('total_amount');
        $session->total_amount = $total ?: null;
        $session->save();

        // 3) Send email notification using the Bid mailable
        $toEmail = config('mail.disposal_notification_email', config('mail.from.address'));
        if ($toEmail) {
            Mail::to($toEmail)->send(new NewBidSubmitted($bid));
        }

        // 4) Redirect to the same summary page used by multi-item bids
        return redirect()
            ->route('bids.show', $session)
            ->with('success', 'Your bid has been submitted successfully.');
    }
}
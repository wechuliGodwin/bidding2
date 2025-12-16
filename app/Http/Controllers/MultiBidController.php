<?php

namespace App\Http\Controllers;

use App\Mail\NewBidSubmitted;
use App\Models\Asset;
use App\Models\Bid;
use App\Models\BidSession;
use App\Models\BidSessionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use PDF;

class MultiBidController extends Controller
{
    // Show multi-item bid form
    public function create()
    {
        $assets = Asset::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('bids.multi_create', compact('assets'));
    }

    // Handle submission of multi-item bid
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bidder_name'   => 'required|string|max:255',
            'bidder_email'  => 'required|email|max:255',
            'bidder_phone'  => 'required|string|max:50',  // REQUIRED now
            'staff_number'  => 'nullable|string|max:50',

            'items'               => 'required|array|min:1',
            'items.*.asset_id'    => 'required|exists:assets,id',
            'items.*.quantity'    => 'required|integer|min:1',
            'items.*.unit_price'  => 'nullable|numeric|min:0',
            'items.*.remarks'     => 'nullable|string|max:2000',
        ]);

        // Create bid session
        $session = new BidSession();
        $session->bidder_name  = $validated['bidder_name'];
        $session->bidder_email = $validated['bidder_email'];
        $session->bidder_phone = $validated['bidder_phone'];
        $session->staff_number = $validated['staff_number'] ?? null;
        $session->reference    = 'BID-' . now()->format('Ymd-His') . '-' . mt_rand(100, 999);
        $session->total_amount = 0;
        $session->save();

        $total = 0;

        foreach ($validated['items'] as $itemData) {
            // Create session item
            $item = new BidSessionItem($itemData);
            $item->bid_session_id = $session->id;
            $item->save();

            if (!is_null($item->total_amount)) {
                $total += $item->total_amount;
            }

            // Also create a regular Bid for admin compatibility
            $asset = Asset::findOrFail($itemData['asset_id']);
            $bid = new Bid();
            $bid->asset_id     = $asset->id;
            $bid->bidder_name  = $session->bidder_name;
            $bid->bidder_email = $session->bidder_email;
            $bid->bidder_phone = $session->bidder_phone;
            $bid->staff_number = $session->staff_number;
            $bid->unit_price   = $itemData['unit_price'] ?? null;
            $bid->quantity     = $itemData['quantity'];
            $bid->remarks      = $itemData['remarks'] ?? null;
            $bid->save();
        }

        $session->total_amount = $total ?: null;
        $session->save();

        // Email per item using existing mailable for each asset
        $toEmail = config('mail.disposal_notification_email', config('mail.from.address'));
        if ($toEmail) {
            $session->load('items.asset');

            foreach ($session->items as $sessionItem) {
                $fakeBid = new Bid([
                    'asset_id'     => $sessionItem->asset_id,
                    'bidder_name'  => $session->bidder_name,
                    'bidder_email' => $session->bidder_email,
                    'bidder_phone' => $session->bidder_phone,
                    'staff_number' => $session->staff_number,
                    'unit_price'   => $sessionItem->unit_price,
                    'quantity'     => $sessionItem->quantity,
                    'total_amount' => $sessionItem->total_amount,
                    'remarks'      => $sessionItem->remarks,
                ]);
                $fakeBid->setRelation('asset', $sessionItem->asset);

                Mail::to($toEmail)->send(new NewBidSubmitted($fakeBid));
            }
        }

        return redirect()
            ->route('bids.show', $session)
            ->with('success', 'Your bid has been submitted successfully.');
    }

    public function show(BidSession $bidSession)
    {
        $bidSession->load('items.asset');

        return view('bids.show', compact('bidSession'));
    }

    public function downloadPdf(BidSession $bidSession)
    {
        $bidSession->load('items.asset');

        $pdf = PDF::loadView('bids.pdf', compact('bidSession'))
            ->setPaper('a4', 'portrait');

        $filename = $bidSession->reference . '.pdf';

        return $pdf->download($filename);
    }
}
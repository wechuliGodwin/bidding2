<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\BidSession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportAdminController extends Controller
{
    public function index(Request $request)
    {
        [$dateFrom, $dateTo] = $this->parseDateRange($request);

        $bidsQuery = Bid::query();
        $sessionsQuery = BidSession::query();
        $awardsQuery = Bid::query()
            ->where('status', Bid::STATUS_AWARDED);

        $this->applyDateFilters($bidsQuery, $dateFrom, $dateTo, 'bids');
        $this->applyDateFilters($sessionsQuery, $dateFrom, $dateTo, 'bid_sessions');
        // For awards, use decided_at window if provided
        if ($dateFrom) {
            $awardsQuery->where('decided_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $awardsQuery->where('decided_at', '<=', $dateTo);
        }

        // High-level metrics
        $totalBids = (clone $bidsQuery)->count();
        $totalBidSessions = (clone $sessionsQuery)->count();
        $sumBidAmount = (clone $bidsQuery)->sum('total_amount');
        $sumSessionAmount = (clone $sessionsQuery)->sum('total_amount');
        $uniqueBidders = (clone $bidsQuery)
            ->select('bidder_email', 'bidder_phone')
            ->distinct()
            ->count();
        $avgBidAmount = $totalBids > 0 ? round($sumBidAmount / $totalBids, 2) : 0;

        // Category breakdown
        $categoryBreakdown = (clone $bidsQuery)
            ->join('assets', 'assets.id', '=', 'bids.asset_id')
            ->selectRaw('COALESCE(assets.category, "Uncategorized") as category')
            ->selectRaw('COUNT(*) as bids_count')
            ->selectRaw('COALESCE(SUM(bids.total_amount), 0) as total_amount')
            ->groupBy('assets.category')
            ->orderByDesc('bids_count')
            ->get();

        // Top assets by total bid amount
        $topAssets = (clone $bidsQuery)
            ->join('assets', 'assets.id', '=', 'bids.asset_id')
            ->selectRaw('assets.id, assets.name, assets.category')
            ->selectRaw('COUNT(*) as bids_count')
            ->selectRaw('COALESCE(SUM(bids.total_amount), 0) as total_amount')
            ->groupBy('assets.id', 'assets.name', 'assets.category')
            ->orderByDesc('total_amount')
            ->limit(5)
            ->get();

        // Recent bid sessions for quick review
        $recentSessions = (clone $sessionsQuery)
            ->withCount('items')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Winners / Awards summary and recent list
        $awardedBids = (clone $awardsQuery)->count();
        $awardedUnits = (clone $awardsQuery)->sum('quantity');
        $awardedValue = (clone $awardsQuery)
            ->selectRaw('COALESCE(SUM(quantity * COALESCE(unit_price, 0)), 0) as total')
            ->value('total');

        $recentAwards = (clone $awardsQuery)
            ->with('asset')
            ->orderByDesc('decided_at')
            ->limit(10)
            ->get();

        return view('admin.reports.index', [
            'filters' => [
                'date_from' => $request->input('date_from'),
                'date_to'   => $request->input('date_to'),
            ],
            'metrics' => [
                'total_bids'        => $totalBids,
                'total_bid_sessions' => $totalBidSessions,
                'sum_bid_amount'    => $sumBidAmount,
                'sum_session_amount' => $sumSessionAmount,
                'unique_bidders'    => $uniqueBidders,
                'avg_bid_amount'    => $avgBidAmount,
            ],
            'categoryBreakdown' => $categoryBreakdown,
            'topAssets' => $topAssets,
            'recentSessions' => $recentSessions,
            'awards' => [
                'awarded_bids' => $awardedBids,
                'awarded_units' => $awardedUnits,
                'awarded_value' => $awardedValue,
            ],
            'recentAwards' => $recentAwards,
        ]);
    }

    private function parseDateRange(Request $request): array
    {
        $from = $request->input('date_from');
        $to = $request->input('date_to');

        $dateFrom = $from ? Carbon::parse($from)->startOfDay() : null;
        $dateTo = $to ? Carbon::parse($to)->endOfDay() : null;

        return [$dateFrom, $dateTo];
    }

    private function applyDateFilters($query, $dateFrom, $dateTo, $table = null): void
    {
        $column = $table ? "{$table}.created_at" : 'created_at';

        if ($dateFrom) {
            $query->where($column, '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->where($column, '<=', $dateTo);
        }
    }
}

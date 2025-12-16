<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'bidder_name',
        'bidder_email',
        'bidder_phone',
        'staff_number',   // NEW
        'unit_price',
        'quantity',
        'total_amount',
        'remarks',
        'status',
        'awarded_quantity',
        'decided_at',
        'decision_notes',
        'award_reference',
    ];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public const STATUS_RECEIVED    = 'received';
    public const STATUS_SHORTLISTED = 'shortlisted';
    public const STATUS_AWARDED     = 'awarded';
    public const STATUS_REJECTED    = 'rejected';

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    protected static function booted()
    {
        static::saving(function (Bid $bid) {
            if ($bid->unit_price !== null && $bid->quantity !== null) {
                $bid->total_amount = $bid->unit_price * $bid->quantity;
            }
        });
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidSessionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'bid_session_id',
        'asset_id',
        'quantity',
        'unit_price',
        'total_amount',
        'remarks',
    ];

    public function session()
    {
        return $this->belongsTo(BidSession::class, 'bid_session_id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    protected static function booted()
    {
        static::saving(function (BidSessionItem $item) {
            if ($item->unit_price !== null && $item->quantity !== null) {
                $item->total_amount = $item->unit_price * $item->quantity;
            }
        });
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'bidder_name',
        'bidder_email',
        'bidder_phone',
        'staff_number',   // NEW
        'total_amount',
        'reference',
    ];

    public function items()
    {
        return $this->hasMany(BidSessionItem::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'size',
        'quantity',
        'category',
        'description',
        'is_active',
    ];

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    // No remaining_quantity logic, since bids do NOT reduce stock.
}
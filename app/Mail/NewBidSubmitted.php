<?php

namespace App\Mail;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewBidSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public Bid $bid;

    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

    public function build()
    {
        return $this->subject('New Asset Disposal Bid Submitted')
            ->view('emails.new_bid_submitted');
    }
}
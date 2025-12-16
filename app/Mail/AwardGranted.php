<?php

namespace App\Mail;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class AwardGranted extends Mailable
{
    use Queueable, SerializesModels;

    public Bid $bid;

    public function __construct(Bid $bid)
    {
        $this->bid = $bid->load('asset');
    }

    public function build()
    {
        $pdf = PDF::loadView('awards.letter', [
            'bid' => $this->bid,
            'asset' => $this->bid->asset,
        ])->setPaper('a4', 'portrait');

        $filename = 'Award-' . ($this->bid->award_reference ?: ('BID-'.$this->bid->id)) . '.pdf';

        return $this->subject('Award Notification – ' . ($this->bid->asset->name ?? 'Asset'))
            ->view('emails.award_granted')
            ->attachData($pdf->output(), $filename, [
                'mime' => 'application/pdf',
            ]);
    }
}

<?php

namespace App\Mail;

use App\Models\WajibPajak;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DonasiTersediaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WajibPajak $wajibPajak) {}

    public function build()
    {
        return $this->subject('Wajib Pajak Disabilitas Butuh Donasi - Samsat Peduli')
            ->view('emails.donasi-tersedia');
    }
}

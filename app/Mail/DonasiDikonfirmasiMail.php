<?php

namespace App\Mail;

use App\Models\Donasi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DonasiDikonfirmasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donasi $donasi) {}

    public function build()
    {
        return $this->subject('Donasi Dikonfirmasi - Samsat Peduli')
            ->view('emails.donasi-dikonfirmasi');
    }
}

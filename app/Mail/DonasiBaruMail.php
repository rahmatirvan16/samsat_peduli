<?php

namespace App\Mail;

use App\Models\Donasi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DonasiBaruMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donasi $donasi) {}

    public function build()
    {
        return $this->subject('Donasi Baru Diterima - Samsat Peduli')
            ->view('emails.donasi-baru');
    }
}

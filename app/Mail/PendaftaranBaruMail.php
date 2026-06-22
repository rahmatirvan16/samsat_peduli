<?php

namespace App\Mail;

use App\Models\WajibPajak;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PendaftaranBaruMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WajibPajak $wajibPajak) {}

    public function build()
    {
        return $this->subject('Pendaftaran Baru WP Disabilitas - Samsat Peduli')
            ->view('emails.pendaftaran-baru');
    }
}

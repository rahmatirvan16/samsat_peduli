<?php

namespace App\Mail;

use App\Models\PajakKendaraan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PajakLunasMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PajakKendaraan $pajakKendaraan) {}

    public function build()
    {
        return $this->subject('Pajak Kendaraan Lunas - Samsat Peduli')
            ->view('emails.pajak-lunas');
    }
}

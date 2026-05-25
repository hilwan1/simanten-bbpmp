<?php

namespace App\Mail;

use App\Models\Permintaan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StatusPermintaanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $permintaan;

    public function __construct(Permintaan $permintaan)
    {
        $this->permintaan = $permintaan;
    }

    public function build()
    {
        return $this
            ->subject('Status Permintaan Barang')
            ->view('emails.status-permintaan');
    }
}

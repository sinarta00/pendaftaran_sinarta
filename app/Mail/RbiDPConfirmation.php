<?php

namespace App\Mail;

use App\Models\RbiParticipant;
use App\Models\RbiPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RbiDPConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $participant;
    public $payment;

    public function __construct(RbiParticipant $participant, RbiPayment $payment)
    {
        $this->participant = $participant;
        $this->payment = $payment;
    }

    public function build()
    {
        return $this->subject('Konfirmasi Pembayaran DP - Risk Based Inspection')
                    ->view('emails.rbi-dp-confirmation');
    }
}

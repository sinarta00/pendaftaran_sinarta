<?php

namespace App\Mail;

use App\Models\RbiParticipant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RbiRegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $participant;

    public function __construct(RbiParticipant $participant)
    {
        $this->participant = $participant;
    }

    public function build()
    {
        return $this->subject('Konfirmasi Pendaftaran Risk Based Inspection')
                    ->view('emails.rbi-registration-confirmation');
    }
}

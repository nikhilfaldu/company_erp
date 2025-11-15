<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CareerApplicationCandidate extends Mailable
{
    use Queueable, SerializesModels;

    public $careerData;

    public function __construct($careerData)
    {
        $this->careerData = $careerData;
    }

    public function build()
    {
        return $this->subject('Thank You for Your Application')
                    ->view('Career::emails.candidate')
                    ->with(['careerData' => $this->careerData]);
    }
}
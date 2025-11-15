<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CareerApplicationOwner extends Mailable
{
    use Queueable, SerializesModels;

    public $careerData;

    public function __construct($careerData)
    {
        $this->careerData = $careerData;
    }

    public function build()
    {
        return $this->subject('New Career Application Received')
                    ->view('Career::emails.owner')
                    ->with(['careerData' => $this->careerData]);
    }
}
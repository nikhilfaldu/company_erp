<?php

namespace RanndassEnquiry\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use RanndassEnquiry\Models\RanndassEnquiry;

class RanndassEnquiryEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;

    public function __construct(RanndassEnquiry $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function build()
    {
        return $this->subject('Ranndass Enquiry Follow-Up')
                    ->view('RanndassEnquiry::email_template');
    }
}
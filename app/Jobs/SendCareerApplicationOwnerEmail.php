<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\CareerApplicationOwner;

class SendCareerApplicationOwnerEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $emailData;
    protected $ownerEmails;

    /**
     * Create a new job instance.
     *
     * @param array $ownerEmails
     * @param array $emailData
     */
    public function __construct($ownerEmails, $emailData)
    {
        $this->ownerEmails = $ownerEmails;
        $this->emailData = $emailData;
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->ownerEmails)->send(new CareerApplicationOwner($this->emailData));
    }
}
<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\CareerApplicationCandidate;

class SendCareerApplicationCandidateEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $emailData;
    protected $candidateEmail;

    /**
     * Create a new job instance.
     *
     * @param string $candidateEmail
     * @param array $emailData
     */
    public function __construct($candidateEmail, $emailData)
    {
        $this->candidateEmail = $candidateEmail;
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
        Mail::to($this->candidateEmail)->send(new CareerApplicationCandidate($this->emailData));
    }
}
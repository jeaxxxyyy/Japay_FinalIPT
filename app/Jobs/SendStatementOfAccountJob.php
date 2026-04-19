<?php

namespace App\Jobs;

use App\Mail\StatementOfAccountMail;
use App\Models\StatementOfAccount;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendStatementOfAccountJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected User $user,
        protected StatementOfAccount $soa,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Send the email
        Mail::to($this->user->email)->send(
            new StatementOfAccountMail($this->user, $this->soa)
        );

        // Mark the SOA as sent
        $this->soa->markAsSent();
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        // Log the failure
        \Log::error('Failed to send SOA for user ' . $this->user->id, [
            'exception' => $exception->getMessage(),
            'soa_id' => $this->soa->id,
        ]);
    }
}

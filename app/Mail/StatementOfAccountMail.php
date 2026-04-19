<?php

namespace App\Mail;

use App\Models\StatementOfAccount;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatementOfAccountMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        protected User $user,
        protected StatementOfAccount $soa,
    ) {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: 'Statement of Account - ' . $this->soa->billing_period,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.statement-of-account',
            with: [
                'user' => $this->user,
                'soa' => $this->soa,
                'orders' => $this->soa->orders()->get(),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => $this->buildPdf(),
                $this->pdfFilename(),
            )->withMime('application/pdf'),
        ];
    }

    protected function buildPdf(): string
    {
        $this->soa->loadMissing('user');

        $html = view('soa-pdf', [
            'soa' => $this->soa,
            'user' => $this->user,
            'orders' => $this->soa->orders()->get(),
            'billingPeriod' => $this->soa->billing_period,
        ])->render();

        return \PDF::loadHTML($html)->output();
    }

    protected function pdfFilename(): string
    {
        return 'SOA_' .
            str_replace(' ', '_', $this->user->name) .
            '_' .
            str_replace(' ', '_', $this->soa->billing_period) .
            '.pdf';
    }
}

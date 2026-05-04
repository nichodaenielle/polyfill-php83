<?php

namespace App\Mail;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TenantRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Tenant  $tenant,
        public User    $admin,
        public ?string $reason = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update on your ' . config('branding.app_name') . ' registration',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.tenant-rejected');
    }
}

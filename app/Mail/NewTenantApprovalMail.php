<?php

namespace App\Mail;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewTenantApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Tenant $tenant,
        public User   $superadmin
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('branding.app_name') . '] New organization pending approval: ' . ($this->tenant->settings['org_name'] ?? $this->tenant->name),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-tenant-approval',
        );
    }
}

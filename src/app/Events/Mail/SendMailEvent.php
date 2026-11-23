<?php

namespace App\Events\Mail;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendMailEvent
{
    use Dispatchable, SerializesModels;

    public string $subject;
    public string $to;
    public string $content;
    public ?string $fromEmail;  // trống = MAIL_FROM_ADDRESS
    public ?string $fromName;   // trống = MAIL_FROM_NAME

    /**
     * Create a new event instance.
     */
    public function __construct(string $subject, string $to, string $content, ?string $fromEmail = null, ?string $fromName = null)
    {
        $this->subject = $subject;
        $this->to = $to;
        $this->content = $content;
        $this->fromEmail = $fromEmail;
        $this->fromName = $fromName;
    }
}

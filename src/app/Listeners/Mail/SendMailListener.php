<?php

namespace App\Listeners\Mail;

use App\Events\Mail\SendMailEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendMailListener implements ShouldQueue
{
    /**
     * Retry tối đa 3 lần
     */
    public $tries = 3;

    /**
     * Delay giữa các lần retry (giây)
     */
    public $backoff = 10;

    /**
     * Handle the event.
     */
    public function handle(SendMailEvent $event): void
    {
        $subject = $event->subject;
        $to = $event->to;
        $content = $event->content;

        try {
            Mail::html($content, function ($message) use ($subject, $to, $event) {
                $message->to($to)->subject($subject);
                if (!empty($event->fromEmail)) {
                    $message->from($event->fromEmail, $event->fromName ?: config('mail.from.name'));
                }
            });

            Log::info('[SendMailListener] Sent email to: ' . $to);
        } catch (\Throwable $e) {
            Log::warning('[SendMailListener] Failed to send email: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e; // để retry
        }
    }
}

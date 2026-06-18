<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    
    public $msg;
    
    public function __construct($message)
    {
        $this->msg = $message;
    }

    
    public function envelope()
    {
        return new Envelope(
            subject: 'Your OTP Code - Travel Club',
        );
    }

    
    public function content()
    {
        return new Content(
            view: 'mails.otpMail',
            with: [
                'message' => $this->msg,
            ],
        );
    }

    
    public function attachments()
    {
        return [];
    }
}

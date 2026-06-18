<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOtp extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $otp_expire_at;
    
    public function __construct($otp, $otp_expire_at)
    {
        $this->otp = $otp;
        $this->otp_expire_at = $otp_expire_at;
    }

    
    public function envelope()
    {
        return new Envelope(
            subject: 'Send Otp',
        );
    }

    
    public function content()
    {
        return new Content(
            view: 'admin.auth.sendOtp',
            with: [
                'otp' => $this->otp,
                'otp_expire_at' => $this->otp_expire_at
            ]
        );
    }

    
    public function attachments()
    {
        return [];
    }
}

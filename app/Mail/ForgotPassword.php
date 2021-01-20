<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgotPassword extends Mailable
{
    use Queueable, SerializesModels;
    public $buildForgotPassword;

    /**
     * Create a new message instance.
     *
     * @param $buildForgotPassword
     */
    public function __construct($buildForgotPassword)
    {
        $this->buildForgotPassword=$buildForgotPassword;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->buildForgotPassword->subject)
            ->view('mail.forgotPassword')
            ->text('mail.forgotPassword_plain');
    }
}

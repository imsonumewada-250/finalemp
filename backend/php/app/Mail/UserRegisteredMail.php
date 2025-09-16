<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $userMobile;

    /**
     * Create a new message instance.
     */
    public function __construct($userName, $userMobile)
    {
        $this->userName = $userName;
        $this->userMobile = $userMobile;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Optico EmpMngt System: User Registration')
                    ->view('emails.user_registered')
                    ->with([
                        'userName' => $this->userName,
                        'userMobile' => $this->userMobile,
                    ]);
    }
}

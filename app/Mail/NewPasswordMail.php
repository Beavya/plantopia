<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class NewPasswordMail extends Mailable
{
    public string $newPassword;

    public function __construct(string $newPassword)
    {
        $this->newPassword = $newPassword;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Восстановление пароля')
            ->view('emails.new-password');
    }
}

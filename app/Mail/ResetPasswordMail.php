<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $token;
    public string $resetUrl;

    /**
     * @param  \App\Models\User  $user
     * @param  string  $token
     * @param  string  $resetUrl
     */
    public function __construct(User $user, string $token, string $resetUrl)
    {
        $this->user = $user;
        $this->token = $token;
        $this->resetUrl = $resetUrl;
    }

    /**
     * Monta o e-mail de redefinição de senha.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('Redefinição de senha - ' . config('app.name'))
            ->markdown('emails.auth.reset-password');
    }
}

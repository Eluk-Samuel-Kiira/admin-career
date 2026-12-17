<?php

namespace App\Mail\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\Job\Country;

class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;
    protected User $user;
    protected ?Country $country;

    public function __construct(User $user, string $code)
    {
        $this->user    = $user;
        $this->code    = $code;
        $this->country = Country::where('code', strtoupper($user->country_code ?? ''))->first();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your ' . $this->countryName() . ' verification code',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.otp-code',
            with: [
                'code'        => $this->code,
                'user'        => $this->user,
                'countryName' => $this->countryName(),
                'countryFlag' => $this->country?->flag ?? '🌍',
            ],
        );
    }

    protected function countryName(): string
    {
        return $this->country?->name ?? ($this->user->country_code ?? 'Stardena Careers');
    }
}
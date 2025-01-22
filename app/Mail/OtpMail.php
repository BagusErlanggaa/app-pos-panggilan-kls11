<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp; // Menyimpan OTP

    /**
     * Create a new message instance.
     *
     * @param string $otp
     * @return void
     */
    public function __construct($otp)
    {
        $this->otp = $otp; // Menyimpan OTP yang dikirimkan
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('authen.otp')
                    ->with(['otp' => $this->otp])
                    ->subject('Your OTP Code') // Optional: menambahkan subjek
                    ->html('<p>Your OTP code is: <strong>' . $this->otp . '</strong></p>'); // Mengirim email dalam format HTML
    }
    
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PlacementPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$code,$amount,$payment_type, $user_type)
    {
        $this->name = $name;
        $this->code = $code;
        $this->amount = $amount;
        $this->payment_type = $payment_type;
        $this->user_type = $user_type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Placement Payment Mail')->markdown('placementpaymentmail')->with(['name' => $this->name, 'code' => $this->code, 'amount' => $this->amount, 'payment_type' => $this->payment_type, 'user_type' => $this->user_type]);
    }
}

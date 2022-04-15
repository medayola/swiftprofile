<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ManualPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$amount,$payment_type,$order_id,$symbol,$type)
    {
        $this->name = $name;
        $this->amount = $amount;
        $this->payment_type = $payment_type;
        $this->type = $type;
        $this->order_id = $order_id;
        $this->symbol = $symbol;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Manual Payment Mail | '.$this->order_id)->markdown('manualpaymentmail')->with(['name' => $this->name, 'amount' => $this->amount, 'payment_type' => $this->payment_type, 'type' => $this->type, 'order_id' => $this->order_id, 'symbol' => $this->symbol]);
    }
}

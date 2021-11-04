<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BalanceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$amount,$order_id, $type)
    {
        $this->name = $name;
        $this->amount = $amount;
        $this->order_id = $order_id;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Balance Payment Mail')->markdown('balancemail')->with(['name' => $this->name, 'type' => $this->type, 'order_id' => $this->order_id, 'amount' => $this->amount]);
    }
}

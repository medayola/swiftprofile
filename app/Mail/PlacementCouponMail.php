<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PlacementCouponMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

     public function __construct($name, $code, $per,$type)
    {
        $this->name = $name;
        $this->code = $code;
        $this->per = $per;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Placement Coupon')->markdown('placementcouponassignmail')->with(['name' => $this->name, 'type' => $this->type, 'code' => $this->code, 'per' => $this->per]);
    }
}

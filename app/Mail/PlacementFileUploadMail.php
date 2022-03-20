<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PlacementFileUploadMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
   public function __construct($name,$code,$type)
    {
        $this->name = $name;
        $this->code = $code;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Placement File upload Mail')->markdown('placementfileuploadmail')->with(['name' => $this->name, 'code' => $this->code, 'type' => $this->type]);
    }
}

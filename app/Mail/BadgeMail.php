<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BadgeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$p_name,$batch_name,$type)
    {
          $this->name = $name;
        $this->p_name = $p_name;
        $this->batch_name = $batch_name;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
       return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Badge and Certificate Mail')->markdown('badgemail')->with(['name' => $this->name, 'type' => $this->type, 'batch_name' => $this->batch_name, 'p_name' => $this->p_name]);
    }

    
}

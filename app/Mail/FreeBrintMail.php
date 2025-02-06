<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Packages;
use App\Calender;
use App\FreeBrint;

class FreeBrintMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

  public function __construct($name,$package_id,$calender_id,$free_id,$type)
    {
        $this->name = $name;
        $this->package_id = $package_id;
        $this->calender_id = $calender_id;
        $this->free_id = $free_id;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $package = Packages::find($this->package_id);
        $calender = Calender::find($this->calender_id);
        $freebrint = FreeBrint::find($this->free_id);

        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Your '.$package->p_name.' '.$calender->batch_name.' Free Registration is Successful')->markdown('freebrintmail')->with(['name' => $this->name, 'package'=>$package, 'calender'=>$calender, 'freebrint'=>$freebrint, 'type'=>$this->type]);
    }
}

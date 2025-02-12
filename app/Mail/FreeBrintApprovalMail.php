<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Packages;
use App\Calender;

class FreeBrintApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name,$package_id,$calender_id)
    {
        //
         $this->name = $name;
        $this->package_id = $package_id;
        $this->calender_id = $calender_id;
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

        return $this->from('hello@swiftprofile.com','SwiftProfile')->subject('Congratulations! You`ve Been Selected for '.$package->p_name.' '.$calender->batch_name.' Free Training')->markdown('freebrintapprovalmail')->with(['name' => $this->name, 'package'=>$package, 'calender'=>$calender]);
    }
}
